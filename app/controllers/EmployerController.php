<?php
class EmployerController extends Controller
{
    public function dashboard(): void
    {
        $user = $this->requireRole('employer');
        $jobs = Job::byEmployer($user['id']);
        $count = fn(string $st) => count(array_filter($jobs, fn($j) => $j['status'] === $st));
        $this->render('employer/dashboard', [
            'title'      => 'Quản lý tin tuyển dụng',
            'jobs'       => $jobs,
            'profile'    => Profile::employer($user['id']),
            'approved'   => $count('approved'),
            'pending'    => $count('pending'),
            'applicants' => array_sum(array_column($jobs, 'applicants')),
        ]);
    }

    // ---------- Hồ sơ doanh nghiệp ----------
    public function profile(): void
    {
        $user = $this->requireRole('employer');
        $this->render('employer/profile', [
            'title'   => 'Hồ sơ doanh nghiệp',
            'profile' => Profile::employer($user['id']),
            'areas'   => Lookup::areas(),
        ]);
    }

    public function updateProfile(): void
    {
        $user = $this->requireRole('employer');
        $this->post();
        $name = $this->str('company_name');
        $web  = $this->str('website');
        if (mb_strlen($name) < 2 || mb_strlen($name) > 150) {
            flash('danger', 'Tên cơ sở phải từ 2 đến 150 ký tự.'); redirect('employer/profile');
        }
        if ($web !== '' && !preg_match('#^https?://#i', $web)) {
            flash('danger', 'Website phải bắt đầu bằng http:// hoặc https://'); redirect('employer/profile');
        }
        Profile::saveEmployer($user['id'], [
            'company_name' => $name,
            'address'      => mb_substr($this->str('address'), 0, 255),
            'area_id'      => $this->int('area_id'),
            'description'  => $this->str('description'),
            'website'      => mb_substr($web, 0, 200),
        ]);
        flash('success', 'Đã lưu hồ sơ doanh nghiệp.');
        redirect('employer/profile');
    }

    // ---------- Tin tuyển dụng ----------
    public function create(): void
    {
        $user = $this->requireRole('employer');
        $p = Profile::employer($user['id']);
        $this->form('Đăng tin tuyển dụng', [
            'title' => '', 'category_id' => '', 'area_id' => $p['area_id'], 'address' => $p['address'],
            'salary_min' => '', 'salary_max' => '', 'slots' => 1, 'deadline' => '',
            'description' => '', 'requirements' => '', 'skills' => '',
        ], [], 'employer/jobs', []);
    }

    public function store(): void
    {
        $user = $this->requireRole('employer');
        $this->post();
        [$data, $errors, $slots, $skills] = $this->collect();
        if ($errors) {
            $this->form('Đăng tin tuyển dụng', $_POST + $data, $errors, 'employer/jobs', Schedule::parse($_POST['schedule'] ?? []), true);
            return;
        }
        $id = Job::create($user['id'], $data);
        Schedule::sync('job', $id, $slots);
        Skill::sync('job', $id, $skills);
        flash('success', 'Đã gửi tin! Tin sẽ hiển thị sau khi quản trị viên kiểm duyệt.');
        redirect('employer');
    }

    public function edit(int $id): void
    {
        $user = $this->requireRole('employer');
        $job  = $this->ownJob($id, $user);
        $job['skills'] = implode(', ', Skill::forJob($id));
        $this->form('Sửa tin tuyển dụng', $job, [], "employer/jobs/$id", Schedule::keys('job', $id), false, $job);
    }

    public function update(int $id): void
    {
        $user = $this->requireRole('employer');
        $job  = $this->ownJob($id, $user);
        $this->post();
        [$data, $errors, $slots, $skills] = $this->collect();
        if ($errors) {
            $this->form('Sửa tin tuyển dụng', $_POST + $data, $errors, "employer/jobs/$id", Schedule::parse($_POST['schedule'] ?? []), true, $job);
            return;
        }
        Job::update($id, $data);
        Schedule::sync('job', $id, $slots);
        Skill::sync('job', $id, $skills);
        flash('success', 'Đã cập nhật tin. Tin sẽ được kiểm duyệt lại trước khi hiển thị.');
        redirect('employer');
    }

    public function close(int $id): void
    {
        $user = $this->requireRole('employer');
        $job  = $this->ownJob($id, $user);
        $this->post();
        if ($job['status'] === 'approved') {
            Job::setStatus($id, 'closed');
            flash('success', 'Đã đóng tin tuyển dụng.');
        }
        redirect('employer');
    }

    public function reopen(int $id): void
    {
        $user = $this->requireRole('employer');
        $job  = $this->ownJob($id, $user);
        $this->post();
        if ($job['status'] === 'closed') {
            Job::setStatus($id, 'approved');   // tin này từng được duyệt nên mở lại luôn
            flash('success', 'Đã mở lại tin tuyển dụng.');
        }
        redirect('employer');
    }

    public function delete(int $id): void
    {
        $user = $this->requireRole('employer');
        $this->ownJob($id, $user);
        $this->post();
        Job::delete($id);
        flash('success', 'Đã xóa tin tuyển dụng.');
        redirect('employer');
    }

    // ---------- Ứng viên ----------
    public function applicants(int $id): void
    {
        $user = $this->requireRole('employer');
        $job  = $this->ownJob($id, $user);
        $apps = Application::forJob($id);
        $this->render('employer/applicants', [
            'title'    => 'Ứng viên – ' . $job['title'],
            'job'      => $job,
            'apps'     => $apps,
            'skillMap' => Skill::forStudents(array_column($apps, 'student_id')),
        ]);
    }

    public function applicationStatus(int $id): void
    {
        $user = $this->requireRole('employer');
        $this->post();
        $app = Application::find($id);
        if (!$app || (int)$app['employer_id'] !== (int)$user['id']) $this->notFound();
        $status = $this->str('status');
        if (isset(APP_STATUS[$status])) {
            Application::setStatus($id, $status);
            flash('success', 'Đã cập nhật trạng thái ứng viên.');
        }
        redirect('employer/jobs/' . $app['job_id'] . '/applicants');
    }

    // ---------- Hàm dùng nội bộ ----------
    /** Lấy tin của đúng nhà tuyển dụng đang đăng nhập, nếu không phải thì 404. */
    private function ownJob(int $id, array $user): array
    {
        $job = Job::find($id);
        if (!$job || (int)$job['employer_id'] !== (int)$user['id']) $this->notFound();
        return $job;
    }

    private function form(string $title, array $values, array $errors, string $action, array $schedule, bool $scheduleIsParsed = false, ?array $job = null): void
    {
        // $schedule có thể là danh sách khóa "2-sang" (từ DB) hoặc cặp [ngày, ca] (từ form lỗi)
        if ($scheduleIsParsed) {
            $schedule = array_map(fn($s) => $s[0] . '-' . $s[1], $schedule);
        }
        $this->render('employer/job_form', [
            'title' => $title, 'values' => $values, 'errors' => $errors, 'action' => $action,
            'schedule' => $schedule, 'job' => $job,
            'categories' => Lookup::categories(), 'areas' => Lookup::areas(),
        ]);
    }

    /** Đọc + kiểm tra dữ liệu form tin tuyển dụng (dùng chung với quản trị viên). */
    private function collect(): array
    {
        return JobForm::collect();
    }
}
