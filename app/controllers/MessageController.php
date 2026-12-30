<?php
class MessageController extends Controller
{
    /** Chỉ người tìm việc và nhà tuyển dụng dùng nhắn tin (quản trị viên không đọc tin nhắn riêng tư). */
    private function member(): array
    {
        $user = $this->requireLogin();
        if (!in_array($user['role'], ['student', 'employer'], true)) {
            http_response_code(403);
            $this->render('errors/403', ['title' => 'Không có quyền truy cập']);
            exit;
        }
        return $user;
    }

    /** Lấy cuộc trò chuyện mà người dùng là thành viên, nếu không phải thì 404. */
    private function conversation(int $id, array $user): array
    {
        $conv = Chat::find($id);
        if (!$conv || !Chat::isMember($conv, (int)$user['id'])) $this->notFound();
        return $conv;
    }

    public function index(): void
    {
        $user = $this->member();
        $this->render('messages/index', ['title' => 'Tin nhắn', 'convs' => Chat::inbox($user['id'])]);
    }

    public function show(int $id): void
    {
        $user = $this->member();
        $conv = $this->conversation($id, $user);
        Chat::markRead($id, $user['id']);
        $msgs = Chat::messages($id);
        $this->render('messages/thread', [
            'title'  => 'Trò chuyện – ' . $conv['job_title'],
            'conv'   => $conv,
            'msgs'   => $msgs,
            'lastId' => $msgs ? (int)end($msgs)['id'] : 0,
            'meId'   => (int)$user['id'],
            'peer'   => $user['role'] === 'student' ? $conv['employer_name'] : $conv['student_name'],
            'peerRole' => $user['role'] === 'student' ? 'Nhà tuyển dụng' : 'Ứng viên',
            'presence' => Presence::describe($user['role'] === 'student' ? $conv['employer_seen'] : $conv['student_seen']),
        ]);
    }

    public function send(int $id): void
    {
        $user = $this->member();
        $conv = $this->conversation($id, $user);
        $this->post();
        $body = $this->str('body');
        $wantsJson = ($_POST['ajax'] ?? '') === '1';

        if ($body === '' || mb_strlen($body) > 1000) {
            if ($wantsJson) { $this->json(['ok' => false, 'error' => 'Tin nhắn phải từ 1 đến 1000 ký tự.'], 422); }
            flash('danger', 'Tin nhắn phải từ 1 đến 1000 ký tự.');
            redirect("messages/$id");
        }
        $newId = Chat::send($id, (int)$user['id'], $body);
        if ($wantsJson) $this->json(['ok' => true, 'id' => $newId]);
        redirect("messages/$id");
    }

    /** Trình duyệt hỏi định kỳ: "có tin nhắn mới sau id X không?" (trả JSON). */
    public function poll(int $id): void
    {
        $user = $this->member();
        $conv = $this->conversation($id, $user);
        $after = $this->int('after', 'get');
        $rows  = Chat::messages($id, $after);
        if ($rows) Chat::markRead($id, $user['id']);
        $peerSeen = Database::value('SELECT last_seen_at FROM users WHERE id = ?',
            [(int)($user['role'] === 'student' ? $conv['employer_id'] : $conv['student_id'])]);
        $this->json(['presence' => Presence::describe($peerSeen ?: null), 'messages' => array_map(fn($m) => [
            'id'        => (int)$m['id'],
            'mine'      => (int)$m['sender_id'] === (int)$user['id'],
            'sender_id' => (int)$m['sender_id'],
            'name'      => $m['sender_name'],
            'initial'   => initial($m['sender_name']),
            'body'      => $m['body'],
            'ts'        => strtotime($m['created_at']),
            'day'       => date('Y-m-d', strtotime($m['created_at'])),
            'day_label' => chat_day_label(strtotime($m['created_at'])),
            'time'      => date('H:i', strtotime($m['created_at'])),
            'full'      => date('H:i d/m/Y', strtotime($m['created_at'])),
        ], $rows)]);
    }

    /** Người tìm việc bấm "Nhắn tin" ở trang chi tiết tin. */
    public function startFromJob(int $jobId): void
    {
        $user = $this->requireRole('student');
        $this->post();
        $job = Job::find($jobId);
        if (!$job || !in_array($job['status'], ['approved', 'closed'], true)) $this->notFound();
        $cid = Chat::open($jobId, (int)$user['id'], (int)$job['employer_id']);
        redirect("messages/$cid");
    }

    /** Nhà tuyển dụng bấm "Nhắn tin" ở danh sách ứng viên (chỉ với người đã ứng tuyển tin của mình). */
    public function startFromApplication(int $appId): void
    {
        $user = $this->requireRole('employer');
        $this->post();
        $app = Application::find($appId);
        if (!$app || (int)$app['employer_id'] !== (int)$user['id']) $this->notFound();
        $cid = Chat::open((int)$app['job_id'], (int)$app['student_id'], (int)$user['id']);
        redirect("messages/$cid");
    }

    private function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
