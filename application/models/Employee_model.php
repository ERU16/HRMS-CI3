<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee_model extends CI_Model {

    /* ===============================
        EMPLOYEE CORE
    =============================== */

    // Ambil semua employee (Dashboard Admin)
    public function get_all_employees()
    {
        $this->db->select('
            e.id,
            e.employee_code,
            e.full_name,
            e.email,
            e.phone,
            d.name AS department,
            p.name AS position,
            p.base_salary
        ');
        $this->db->from('employees e');
        $this->db->join('departments d', 'd.id = e.department_id', 'left');
        $this->db->join('positions p', 'p.id = e.position_id', 'left');
        return $this->db->get()->result();
    }

    // Ambil detail employee by ID
    public function get_employee_by_id($id)
    {
        $this->db->select('
            e.*,
            d.name AS department,
            p.name AS position,
            p.base_salary,
            emp.join_date,
            emp.employment_type,
            m.full_name AS manager_name
        ');
        $this->db->from('employees e');
        $this->db->join('departments d', 'd.id = e.department_id', 'left');
        $this->db->join('positions p', 'p.id = e.position_id', 'left');
        $this->db->join('employment emp', 'emp.employee_id = e.id', 'left');
        $this->db->join('employees m', 'm.id = emp.manager_id', 'left');
        $this->db->where('e.id', $id);
        return $this->db->get()->row();
    }

    /* ===============================
        ATTENDANCE
    =============================== */

    public function get_attendance_by_employee($employee_id, $month)
    {
        $this->db->from('attendance');
        $this->db->where('employee_id', $employee_id);
        $this->db->like('date', $month, 'after'); // contoh: 2026-01
        return $this->db->get()->result();
    }

    /* ===============================
        LEAVE
    =============================== */

    public function get_approved_leave($employee_id, $month)
    {
        $this->db->from('leave_requests');
        $this->db->where('employee_id', $employee_id);
        $this->db->where('status', 'approved');
        $this->db->like('start_date', $month, 'after');
        return $this->db->get()->result();
    }

    /* ===============================
        SALARY COMPONENT
    =============================== */

    public function get_salary_components($employee_id, $type)
    {
        $this->db->from('salary_components');
        $this->db->where([
            'employee_id' => $employee_id,
            'component_type' => $type
        ]);
        return $this->db->get()->result();
    }

    /* ===============================
        PAYROLL
    =============================== */

    public function get_latest_payroll($employee_id)
    {
        $this->db->from('payroll');
        $this->db->where('employee_id', $employee_id);
        $this->db->order_by('payroll_month', 'DESC');
        return $this->db->get()->row();
    }

    public function get_payroll_by_month($employee_id, $month)
    {
        $this->db->from('payroll');
        $this->db->where([
            'employee_id' => $employee_id,
            'payroll_month' => $month
        ]);
        return $this->db->get()->row();
    }

    /* ===============================
        DASHBOARD COUNTER
    =============================== */

    public function count_employees()
    {
        return $this->db->count_all('employees');
    }

    public function count_present_today()
    {
        $today = date('Y-m-d');
        $this->db->where('date', $today);
        $this->db->where('status', 'present');
        return $this->db->count_all_results('attendance');
    }

}
