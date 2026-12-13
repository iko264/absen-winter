<?php namespace Hammed\Presensi\Components;

use Auth;
use Flash;
use Redirect;
use Cms\Classes\ComponentBase;
use Hammed\Presensi\Models\Attendance;
use Hammed\Presensi\Models\Employee;
use Illuminate\Database\QueryException;

class Presensi extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'Presensi Pegawai',
            'description' => 'Menampilkan dan mencatat presensi masuk dan pulang pegawai.',
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function onRun()
    {
        $employee = $this->employee();
        $attendance = $employee
            ? Attendance::forEmployeeToday($employee->id)
            : null;

        $now = Attendance::now();

        $this->page['employee'] = $employee;
        $this->page['attendance'] = $attendance;
        $this->page['today'] = $now;
        $this->page['currentTime'] = $now->format('H:i:s');
    }

    public function onMasuk()
    {
        if (!$employee = $this->employee()) {
            Flash::error('Data pegawai tidak ditemukan untuk akun ini.');
            return Redirect::refresh();
        }

        $now = Attendance::now();
        $attendance = Attendance::forEmployeeToday($employee->id);

        if (!$attendance) {
            try {
                $attendance = new Attendance();
                $attendance->employee_id = $employee->id;
                $attendance->date = $now->toDateString();
                $attendance->save();
            } catch (QueryException $ex) {
                $attendance = Attendance::forEmployeeToday($employee->id);
            }
        }

        if (!$attendance) {
            Flash::error('Presensi masuk gagal disimpan. Silakan coba lagi.');
            return Redirect::refresh();
        }

        if ($attendance->check_in) {
            Flash::error('Presensi masuk hari ini sudah tercatat.');
            return Redirect::refresh();
        }

        $attendance->check_in = $now->format('H:i:s');
        $attendance->save();

        Flash::success('Presensi masuk berhasil dicatat pukul ' . $now->format('H:i') . '.');
        return Redirect::refresh();
    }

    public function onPulang()
    {
        if (!$employee = $this->employee()) {
            Flash::error('Data pegawai tidak ditemukan untuk akun ini.');
            return Redirect::refresh();
        }

        $attendance = Attendance::forEmployeeToday($employee->id);

        if (!$attendance || !$attendance->check_in) {
            Flash::error('Silakan lakukan presensi masuk terlebih dahulu.');
            return Redirect::refresh();
        }

        if ($attendance->check_out) {
            Flash::error('Presensi pulang hari ini sudah tercatat.');
            return Redirect::refresh();
        }

        $now = Attendance::now();
        $attendance->check_out = $now->format('H:i:s');
        $attendance->save();

        Flash::success('Presensi pulang berhasil dicatat pukul ' . $now->format('H:i') . '.');
        return Redirect::refresh();
    }

    protected function employee()
    {
        $user = Auth::getUser();

        if (!$user) {
            return null;
        }

        return Employee::where('user_id', $user->id)->first();
    }
}
