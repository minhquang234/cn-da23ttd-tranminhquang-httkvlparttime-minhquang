<?php
class AdminController extends Controller
{
    public function dashboard(): void
    {
        $this->requireRole('admin');
        $this->render('admin/dashboard', [
            'title'   => 'Bảng điều khiển quản trị',
            'stats'   => Job::adminStats(),
            'pending' => array_slice(Job::byStatus('pending'), 0, 5),
        ], 'admin');
    }

    // ---------- Kiểm duyệt tin ----------
    public function jobs(): void
    {
        $this->requireRole('admin');
        $status = $this->str('status', 'get');
        if (!isset(JOB_STATUS[$status])) $status = 'pending';
        $this->render('admin/jobs', [
            'title'  => 'Kiểm duyệt tin tuyển dụng',
            'status' => $status,
            'jobs'   => Job::byStatus($status),
        ], 'admin');
    }

    public function approve(int $id): void
    {
        $this->requireRole('admin');
        $this->post();
        if (Job::find($id)) {
            Job::setStatus($id, 'approved');
            flash('success', 'Đã duyệt tin. Tin đã hiển thị công khai.');
        }
        redirect('admin/jobs?status=pending');
    }

    public function reject(int $id): void
    {
        $this->requireRole('admin');
        $this->post();
        $reason = mb_substr($this->str('reason'), 0, 255);
        if ($reason === '') {
            flash('danger', 'Vui lòng nhập lý do từ chối để nhà tuyển dụng chỉnh sửa.');
        } elseif (Job::find($id)) {
            Job::setStatus($id, 'rejected', $reason);
            flash('success', 'Đã từ chối tin.');
        }
        redirect('admin/jobs?status=pending');
    }

    public function editJob(int $id): void
    {
        $this->requireRole('admin');
        $job = Job::find($id) ?? $this->notFound();
        $job['skills'] = implode(', ', Skill::forJob($id));
        $this->jobForm($job, [], Schedule::keys('job', $id), $job);
    }

    public function updateJob(int $id): void
    {
        $this->requireRole('admin');
        $job = Job::find($id) ?? $this->notFound();
        $this->post();
        [$data, $errors, $slots, $skills] = JobForm::collect();
        $status = $this->str('status');
        $reason = mb_substr($this->str('reject_reason'), 0, 255);
        if (!isset(JOB_STATUS[$status])) $errors[] = 'Trạng thái không hợp lệ.';
        if ($status === 'rejected' && $reason === '') $errors[] = 'Tin bị từ chối cần có lý do.';
        if ($errors) {
            $sched = array_map(fn($s) => $s[0] . '-' . $s[1], Schedule::parse($_POST['schedule'] ?? []));
            $this->jobForm($_POST + $data, $errors, $sched, $job);
            return;
        }
        Job::adminUpdate($id, $data, $status, $reason);
        Schedule::sync('job', $id, $slots);
        Skill::sync('job', $id, $skills);
        flash('success', 'Đã cập nhật tin tuyển dụng.');
        redirect('admin/jobs?status=' . $status);
    }

    private function jobForm(array $values, array $errors, array $schedule, array $job): void
    {
        $id = (int)$job['id'];
        $this->render('employer/job_form', [
            'title' => 'Sửa tin #' . $id . ' (quản trị)', 'values' => $values, 'errors' => $errors,
            'action' => "admin/jobs/$id/update", 'schedule' => $schedule, 'job' => $job,
            'categories' => Lookup::categories(), 'areas' => Lookup::areas(),
            'embedded' => true, 'cancel' => 'admin/jobs?status=' . $job['status'],
        ], 'admin');
    }

    public function deleteJob(int $id): void
    {
        $this->requireRole('admin');
        $this->post();
        Job::delete($id);
        flash('success', 'Đã xóa tin tuyển dụng.');
        redirect('admin/jobs?status=' . urlencode($this->str('back') ?: 'approved'));
    }

    // ---------- Người dùng ----------
    public function users(): void
    {
        $this->requireRole('admin');
        $role = $this->str('role', 'get');
        if (!in_array($role, ['student', 'employer', 'admin'], true)) $role = '';
        $this->render('admin/users', ['title' => 'Quản lý người dùng', 'role' => $role, 'users' => User::all($role)], 'admin');
    }

    public function editUser(int $id): void
    {
        $this->requireRole('admin');
        $target = User::find($id) ?? $this->notFound();
        $this->render('admin/user_form', [
            'title' => 'Sửa người dùng', 'target' => $target, 'errors' => [], 'values' => $target,
            'company' => $target['role'] === 'employer' ? Profile::employer($id)['company_name'] : null,
        ], 'admin');
    }

    public function updateUser(int $id): void
    {
        $admin  = $this->requireRole('admin');
        $target = User::find($id) ?? $this->notFound();
        $this->post();
        $d = [
            'full_name' => $this->str('full_name'),
            'email'     => mb_strtolower($this->str('email')),
            'phone'     => $this->str('phone'),
            'status'    => $this->str('status') === 'locked' ? 'locked' : 'active',
        ];
        $company  = $this->str('company_name');
        $password = $_POST['new_password'] ?? '';
        $errors = [];
        if (mb_strlen($d['full_name']) < 2 || mb_strlen($d['full_name']) > 100) $errors[] = 'Họ tên phải từ 2 đến 100 ký tự.';
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ.';
        elseif (User::emailTaken($d['email'], $id)) $errors[] = 'Email này đã thuộc về tài khoản khác.';
        if ($d['phone'] !== '' && !preg_match('/^(0|\+84)[0-9]{9,10}$/', $d['phone'])) $errors[] = 'Số điện thoại không hợp lệ.';
        if ($password !== '' && strlen($password) < 6) $errors[] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
        if ($target['role'] === 'employer' && mb_strlen($company) < 2) $errors[] = 'Tên cơ sở phải có ít nhất 2 ký tự.';
        if ($id === (int)$admin['id'] && $d['status'] === 'locked') $errors[] = 'Bạn không thể khóa chính mình.';
        if ($target['role'] === 'admin' && $d['status'] === 'locked') $errors[] = 'Không thể khóa tài khoản quản trị.';

        if ($errors) {
            $this->render('admin/user_form', [
                'title' => 'Sửa người dùng', 'target' => $target, 'errors' => $errors, 'values' => $d,
                'company' => $target['role'] === 'employer' ? $company : null,
            ], 'admin');
            return;
        }
        User::adminUpdate($id, $d, $password);
        if ($target['role'] === 'employer') Profile::setCompanyName($id, $company);
        flash('success', 'Đã cập nhật người dùng.' . ($password !== '' ? ' Mật khẩu đã được đặt lại.' : ''));
        redirect('admin/users');
    }

    public function deleteUser(int $id): void
    {
        $admin = $this->requireRole('admin');
        $this->post();
        $target = User::find($id);
        if (!$target || $target['role'] === 'admin' || $id === (int)$admin['id']) {
            flash('danger', 'Không thể xóa tài khoản này.');
        } else {
            User::delete($id);
            flash('success', 'Đã xóa người dùng cùng toàn bộ dữ liệu liên quan.');
        }
        redirect('admin/users');
    }

    public function toggleUser(int $id): void
    {
        $admin = $this->requireRole('admin');
        $this->post();
        if ($id === (int)$admin['id']) {
            flash('danger', 'Bạn không thể khóa chính mình.');
        } else {
            User::toggleStatus($id);
            flash('success', 'Đã thay đổi trạng thái tài khoản.');
        }
        redirect('admin/users');
    }

    // ---------- Ngành nghề ----------
    public function categories(): void
    {
        $this->requireRole('admin');
        $this->render('admin/categories', ['title' => 'Quản lý ngành nghề', 'categories' => Lookup::categoriesWithCount()], 'admin');
    }

    public function addCategory(): void
    {
        $this->requireRole('admin');
        $this->post();
        $name = $this->str('name');
        if (mb_strlen($name) < 2 || mb_strlen($name) > 60) {
            flash('danger', 'Tên ngành nghề phải từ 2 đến 60 ký tự.');
        } elseif (!Lookup::addCategory($name)) {
            flash('danger', 'Ngành nghề này đã tồn tại.');
        } else {
            flash('success', 'Đã thêm ngành nghề.');
        }
        redirect('admin/categories');
    }

    public function updateCategory(int $id): void
    {
        $this->requireRole('admin');
        $this->post();
        $name = $this->str('name');
        if (mb_strlen($name) < 2 || mb_strlen($name) > 60) {
            flash('danger', 'Tên ngành nghề phải từ 2 đến 60 ký tự.');
        } elseif (!Lookup::renameCategory($id, $name)) {
            flash('danger', 'Đã có ngành nghề khác trùng tên này.');
        } else {
            flash('success', 'Đã đổi tên ngành nghề.');
        }
        redirect('admin/categories');
    }

    public function deleteCategory(int $id): void
    {
        $this->requireRole('admin');
        $this->post();
        if (Lookup::deleteCategory($id)) flash('success', 'Đã xóa ngành nghề.');
        else flash('danger', 'Không thể xóa: ngành nghề này đang có tin tuyển dụng.');
        redirect('admin/categories');
    }
}
