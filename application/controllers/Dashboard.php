<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // proteksi halaman dashboard
        is_logged_in();
    }

    public function index()
    {
        $data['title'] = 'Dashboard HRMS';
        $data['user']  = $this->session->userdata();
        if (empty($data['user'])) {
            redirect('auth');
        }else {
        $attendance_today = null;

        // hanya employee yang punya attendance
        if (isset($data['user']['role']) && $data['user']['role'] === 'employee') {

            $employee_id = $data['user']['employee_id'];
            $today = date('Y-m-d');

            $attendance_today = $this->db->get_where('attendance', [
                'employee_id' => $employee_id,
                'date' => $today
            ])->row_array();

            // total kehadiran untuk employee ini (semua baris attendance)
            $attendance_count = $this->db->where('employee_id', $employee_id)
                                         ->from('attendance')
                                         ->count_all_results();
            $data['attendance_count'] = $attendance_count;

            if (!empty($attendance_today)) {
                // create WIB-formatted strings for display
                $tz = new DateTimeZone('Asia/Jakarta');
                if (!empty($attendance_today['check_in'])) {
                    $dt = DateTime::createFromFormat('Y-m-d H:i:s', $attendance_today['date'].' '.$attendance_today['check_in'], $tz);
                    if ($dt) {
                        $attendance_today['check_in_wib'] = $dt->format('H:i:s') . ' WIB';
                    } else {
                        $attendance_today['check_in_wib'] = $attendance_today['check_in'] . ' WIB';
                    }
                }
                if (!empty($attendance_today['check_out'])) {
                    $dt2 = DateTime::createFromFormat('Y-m-d H:i:s', $attendance_today['date'].' '.$attendance_today['check_out'], $tz);
                    if ($dt2) {
                        $attendance_today['check_out_wib'] = $dt2->format('H:i:s') . ' WIB';
                    } else {
                        $attendance_today['check_out_wib'] = $attendance_today['check_out'] . ' WIB';
                    }
                }
            }
        }

            $data['attendance_today'] = $attendance_today;
            // Convert session userdata object to array for easier access in views
            $data['user'] = (array) $data['user'];
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('templates/topbar', $data);
            $this->load->view('dashboard/index', $data);
            $this->load->view('templates/footer');
        }
    }
}
