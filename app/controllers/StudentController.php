<?php
class StudentController extends Controller
{
    public function profile(): void
    {
        $user = $this->requireRole('student');
        $this->render('student/profile', [
            'title'    => 'Hồ sơ của tôi',
            'profile'  => Profile::student($user['id']),
            'skills'   => implode(', ', Skill::forStudent($user['id'])),
            'schedule' => Schedule::keys('student', $user['id']),
            'areas'    => Lookup::areas(),
        ]);
    }

    public function updateProfile(): void
    {
        $user = $this->requireRole('student');
        $this->post();
        $salary = $this->int('expected_salary');
        $area   = $this->int('area_id');
        $errors = [];
        if ($salary < 0 || $salary > 1000000) $errors[] = 'Mức lương mong muốn không hợp lệ.';
        if ($area && !Database::value('SELECT COUNT(*) FROM areas WHERE id = ?', [$area])) $errors[] = 'Khu vực không hợp lệ.';
        if (mb_strlen($this->str('bio')) > 1000) $errors[] = 'Giới thiệu bản thân tối đa 1000 ký tự.';
        if ($errors) {
            foreach ($errors as $err) flash('danger', $err);
            redirect('profile');
        }

        Profile::saveStudent($user['id'], [
            'school' => mb_substr($this->str('school'), 0, 120),
            'major'  => mb_substr($this->str('major'), 0, 120),
            'bio'    => $this->str('bio'),
            'area_id' => $area,
            'expected_salary' => $salary,
        ]);
        Skill::sync('student', $user['id'], Skill::parse($this->str('skills')));
        Schedule::sync('student', $user['id'], Schedule::parse($_POST['schedule'] ?? []));
        flash('success', 'Đã lưu hồ sơ. Hồ sơ càng đầy đủ thì gợi ý việc làm càng chính xác.');
        redirect('profile');
    }

    /** Trang "Việc phù hợp với bạn". */
    public function recommendations(): void
    {
        $user = $this->requireRole('student');
        $ctx  = Recommender::context($user['id']);
        $jobs = Recommender::recommend($user['id']);
        $ids  = array_column($jobs, 'id');
        $this->render('student/recommendations', [
            'title'    => 'Việc phù hợp với bạn',
            'hasData'  => Recommender::hasData($ctx),
            'ctx'      => $ctx,
            'jobs'     => $jobs,
            'skillMap' => Skill::forJobs($ids),
            'shiftMap' => Schedule::shiftsOfJobs($ids),
            'savedIds' => Job::savedIds($user['id']),
        ]);
    }

    public function saved(): void
    {
        $user = $this->requireRole('student');
        $jobs = Job::saved($user['id']);
        $ids  = array_column($jobs, 'id');
        $this->render('student/saved', [
            'title'    => 'Việc đã lưu',
            'jobs'     => $jobs,
            'skillMap' => Skill::forJobs($ids),
            'shiftMap' => Schedule::shiftsOfJobs($ids),
            'savedIds' => $ids,
        ]);
    }

    public function toggleSave(int $jobId): void
    {
        $user = $this->requireRole('student');
        $this->post();
        $job = Job::find($jobId);
        if (!$job) $this->notFound();
        $now = Job::toggleSaved($user['id'], $jobId);
        flash('success', $now ? 'Đã lưu tin này.' : 'Đã bỏ lưu tin.');
        $back = $_SERVER['HTTP_REFERER'] ?? '';
        // chỉ quay lại nếu cùng website
        $host = preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? '');
        if ($back && parse_url($back, PHP_URL_HOST) === $host) {
            header('Location: ' . $back);
            exit;
        }
        redirect('jobs/' . $jobId);
    }
}
