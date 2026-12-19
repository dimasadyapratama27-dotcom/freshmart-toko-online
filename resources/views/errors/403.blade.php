@include('errors.page', ['code' => 403, 'title' => 'Akses ditolak', 'message' => $exception->getMessage() ?: 'Anda tidak punya akses ke halaman ini.'])
