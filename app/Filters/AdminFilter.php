<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\I18n\Time;

class AdminFilter implements FilterInterface
{
    /**
     * Do whatever processing this filter needs to do.
     * By default it should not return anything during
     * normal execution. However, when an abnormal state
     * is found, it should return an instance of
     * CodeIgniter\HTTP\Response. If it does, script
     * execution will end and that Response will be
     * sent back to the client, allowing for error pages,
     * redirects, etc.
     *
     * @param RequestInterface $request
     * @param array|null       $arguments
     *
     * @return mixed
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        session();
        $time = new Time('Asia/Jakarta');
        if (!session('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Silahkan login terlebih dahulu');
        }

        if (session('time_login') < $time->subDays(7)->toDateTimeString()) {
            session()->destroy();
            return redirect()->to('login')->with('error', 'Sesi login telah habis');
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->get_user(['username' => session('username')], 'name, email, role, is_active');

        if (!$user) {
            session()->destroy();
            return redirect()->to('login')->with('error', 'Akun telah dikeluarkan');
        }

        // check admin only
        if ($user['role'] !== 'admin') {
            return redirect()->to('user')->with('failed', 'Anda tidak memiliki akses');
        }
    }

    /**
     * Allows After filters to inspect and modify the response
     * object as needed. This method does not allow any way
     * to stop execution of other after filters, short of
     * throwing an Exception or Error.
     *
     * @param RequestInterface  $request
     * @param ResponseInterface $response
     * @param array|null        $arguments
     *
     * @return mixed
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}
