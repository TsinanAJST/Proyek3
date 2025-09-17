<?php
if (!function_exists('back_dashboard_url')) {
    function back_dashboard_url() {
        $role = session()->get('role_id');
        if ($role == 1) {
            return site_url('admin');
        } else {
            return site_url('mahasiswa');
        }
    }
}
