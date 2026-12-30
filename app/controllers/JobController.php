<?php
class JobController extends Controller
{
    /** Danh sách việc làm + tìm kiếm + lọc + phân trang. */
    public function index(): void
    {
        $filters = [
            'q'        => mb_substr($this->str('q', 'get'), 0, 80),
            'category' => $this->int('category', 'get'),
            'area'     => $this->int('area', 'get'),
            'salary'   => $this->int('salary', 'get'),
            'shift'    => array_values(array_intersect(array_keys(SHIFTS), array_map('strval', (array)($_GET['shift'] ?? [])))),  // chọn nhiều ca
            'sort'     => $this->str('sort', 'get') === 'salary' ? 'salary' : 'new',
        ];
        $perPage = (require APP . '/config/config.php')['app']['per_page'];
        $page    = max(1, $this->int('page', 'get'));
        [$jobs, $total] = Job::search($filters, $page, $perPage);
        $pages = max(1, (int)ceil($total / $perPage));
        if ($page > $pages) {                       // gõ trang quá lớn -> lấy trang cuối
            $page = $pages;
            [$jobs, $total] = Job::search($filters, $page, $perPage);
        }
        $ids   = array_column($jobs, 'id');

        $this->render('jobs/index', [
            'title'      => 'Tìm việc làm part-time',
            'filters'    => $filters,
            'jobs'       => $jobs,
            'total'      => $total,
            'page'       => $page,
            'pages'      => $pages,
            'categories' => Lookup::categories(),
            'areas'      => Lookup::areas(),
            'skillMap'   => Skill::forJobs($ids),
            'shiftMap'   => Schedule::shiftsOfJobs($ids),
            'savedIds'   => Auth::is('student') ? Job::savedIds(Auth::user()['id']) : [],
        ]);
    }

    public function show(int $id): void
    {
        $job  = Job::find($id);
        $user = Auth::user();
        if (!$job) $this->notFound();

        $isOwner = $user && ($user['id'] == $job['employer_id'] || $user['role'] === 'admin');
        $live    = $job['status'] === 'approved' && ($job['deadline'] === null || $job['deadline'] >= date('Y-m-d'));
        // Tin chưa duyệt / bị từ chối chỉ chủ tin và admin xem được
        if (!$live && !$isOwner && $job['status'] !== 'closed') $this->notFound();
        if (!$isOwner) Job::addView($id);

        $isStudent = $user && $user['role'] === 'student';
        $this->render('jobs/show', [
            'title'    => $job['title'],
            'job'      => $job,
            'skills'   => Skill::forJob($id),
            'schedule' => Schedule::keys('job', $id),
            'live'     => $live,
            'isOwner'  => $isOwner,
            'saved'    => $isStudent && Job::isSaved($user['id'], $id),
            'applied'  => $isStudent && Application::exists($id, $user['id']),
            'match'    => $isStudent ? Recommender::forJob($user['id'], $job) : null,
        ]);
    }
}
