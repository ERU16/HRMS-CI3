<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Attendance extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // pastikan user login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    /**
     * CHECK IN
     */
    public function check_in()
    {
        if ($this->session->userdata('role') !== 'employee') {
            show_error('Akses ditolak', 403);
        }

        $employee_id = $this->session->userdata('employee_id');
        $tz = new DateTimeZone('Asia/Jakarta');
        $now = new DateTime('now', $tz);
        $today = $now->format('Y-m-d');

    // Cegah double check-in
    $exists = $this->db->get_where('attendance', [
        'employee_id' => $employee_id,
        'date' => $today
    ])->row();

    if ($exists) {
        $this->session->set_flashdata('error', 'Anda sudah melakukan check-in hari ini.');
        redirect('dashboard');
    }

    // =========================
    // LOGIKA STATUS ⬇️
    // =========================
    $check_in_time = $now->format('H:i:s');
    $office_start  = '08:00:00';

    $status = ($check_in_time <= $office_start) ? 'present' : 'late';

    // Insert attendance
    $this->db->insert('attendance', [
        'employee_id' => $employee_id,
        'date'        => $today,
        'check_in'    => $check_in_time,
        'status'      => $status
    ]);

    $msg = ($status === 'late') 
        ? 'Check-in berhasil, Anda terlambat.'
        : 'Check-in berhasil.';

    $this->session->set_flashdata('success', $msg);
    redirect('dashboard');
}


    /**
     * CHECK OUT
     */
    public function check_out()
    {
        if ($this->session->userdata('role') !== 'employee') {
            show_error('Akses ditolak', 403);
        }

        $employee_id = $this->session->userdata('employee_id');
        $tz = new DateTimeZone('Asia/Jakarta');
        $now = new DateTime('now', $tz);
        $today = $now->format('Y-m-d');

        $attendance = $this->db->get_where('attendance', [
            'employee_id' => $employee_id,
            'date'        => $today,
            'check_out'   => NULL
        ])->row();

        if (!$attendance) {
            $this->session->set_flashdata('error', 'Anda belum melakukan check-in.');
            redirect('dashboard');
        }

        $check_out = $now->format('H:i:s');

        // hitung jam kerja menggunakan DateTime di timezone WIB
        $tz = new DateTimeZone('Asia/Jakarta');
        $start_dt = DateTime::createFromFormat('Y-m-d H:i:s', $attendance->date . ' ' . $attendance->check_in, $tz);
        $end_dt = DateTime::createFromFormat('Y-m-d H:i:s', $today . ' ' . $check_out, $tz);
        if ($start_dt && $end_dt) {
            $diff_seconds = $end_dt->getTimestamp() - $start_dt->getTimestamp();
            if ($diff_seconds < 0) {
                $diff_seconds = 0;
            }
            $work_hours = round($diff_seconds / 3600, 2);
        } else {
            $work_hours = null;
        }

        $this->db->where('id', $attendance->id);
        $this->db->update('attendance', [
            'check_out'  => $check_out,
            'work_hours' => $work_hours
        ]);

        $this->session->set_flashdata('success', 'Check-out berhasil.');
        redirect('dashboard');
    }
}
