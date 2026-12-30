<?php
class ApplicationController extends Controller
{
    public function store(int $jobId): void
    {
        $user = $this->requireRole('student');
        $this->post();
        $job = Job::find($jobId);
        if (!$job) $this->notFound();

        $open = $job['status'] === 'approved' && ($job['deadline'] === null || $job['deadline'] >= date('Y-m-d'));
        $msg  = $this->str('message');
        if (!$open) {
            flash('danger', 'Tin tuyển dụng này đã đóng hoặc hết hạn.');
        } elseif (Application::exists($jobId, $user['id'])) {
            flash('warning', 'Bạn đã ứng tuyển tin này rồi.');
        } elseif (mb_strlen($msg) > 1000) {
            flash('danger', 'Lời nhắn tối đa 1000 ký tự.');
        } else {
            Application::create($jobId, $user['id'], $msg);
            flash('success', 'Ứng tuyển thành công! Nhà tuyển dụng sẽ xem hồ sơ của bạn.');
        }
        redirect('jobs/' . $jobId);
    }

    public function mine(): void
    {
        $user = $this->requireRole('student');
        $this->render('student/applications', [
            'title' => 'Đơn ứng tuyển của tôi',
            'apps'  => Application::forStudent($user['id']),
        ]);
    }

    public function withdraw(int $id): void
    {
        $user = $this->requireRole('student');
        $this->post();
        if (Application::withdraw($id, $user['id'])) {
            flash('success', 'Đã rút đơn ứng tuyển.');
        } else {
            flash('danger', 'Không thể rút đơn này (đơn đã được xử lý hoặc không tồn tại).');
        }
        redirect('my-applications');
    }
}
