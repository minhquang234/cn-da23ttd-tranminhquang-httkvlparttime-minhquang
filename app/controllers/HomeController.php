<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $jobs = Job::latest(6);
        // Người tìm việc đã đăng nhập: thêm 3 gợi ý phù hợp nhất lên trang chủ
        $recommended = Auth::is('student') ? Recommender::recommend(Auth::user()['id'], 3) : [];
        $ids = array_merge(array_column($jobs, 'id'), array_column($recommended, 'id'));

        $this->render('home/index', [
            'title'       => 'Tìm việc làm thêm phù hợp với bạn',
            'stats'       => Job::stats(),
            'categories'  => Lookup::categoriesWithCount(),
            'areas'       => Lookup::areas(),
            'jobs'        => $jobs,
            'recommended' => $recommended,
            'skillMap'    => Skill::forJobs($ids),
            'shiftMap'    => Schedule::shiftsOfJobs($ids),
            'savedIds'    => Auth::is('student') ? Job::savedIds(Auth::user()['id']) : [],
        ]);
    }

}
