<?php

namespace ilhamrhmtkbr\App\Controller;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Domain\User;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Helper\Components\AlertWithCloseHelper;
use ilhamrhmtkbr\App\Helper\UrlHelper;
use ilhamrhmtkbr\App\Repository\EmployeeRepository;
use ilhamrhmtkbr\App\Repository\SessionRepository;
use ilhamrhmtkbr\App\Repository\UserRepository;
use ilhamrhmtkbr\App\Service\EmployeeService;
use ilhamrhmtkbr\App\Service\SessionService;
use ilhamrhmtkbr\App\Tool\View;
use ilhamrhmtkbr\App\Utils\PDFGenerator;

class EmployeeController
{
    private EmployeeRepository $employeeRepository;
    private EmployeeService $employeeService;
    private User $user;

    public function __construct()
    {
        $connection = Database::getConnection();
        $sessionRepository = new SessionRepository($connection);
        $userRepository = new UserRepository($connection);
        $this->employeeRepository = new EmployeeRepository($connection);
        $sessionService = new SessionService($sessionRepository, $userRepository);
        $this->user = $sessionService->current();
        $this->employeeService = new EmployeeService();
    }

    public function attendanceCheck()
    {
        try {
            $this->employeeService->storeAttendanceCheck($this->user);
            $successData = AlertWithCloseHelper::setAlertData('success', 'Success Update Attendance', 'success-attendance-check');
            $sessionFlash = ['float' => $successData];
            View::redirect('/employee/attendance')->withSessionFlash($sessionFlash);
        } catch (ValidationException $exception) {
            $errorData = AlertWithCloseHelper::setAlertData('danger', $exception->getErrors()['float'] ?? null, 'error-attendance-check');
            $sessionFlash = ['float' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/employee/attendance')->withSessionFlash($sessionFlash);
        }
    }

    public function viewEmployee()
    {
        View::render(
            'Employee/Employee',
            $this->user,
            'Employee',
            data: $this->employeeRepository->findEmployee($this->user->email),
            cssFile: 'Employee/Employee'
        );
    }

    public function downloadPdfAttendance()
    {
        try {
            $data = $this->employeeRepository->findAttendance(UrlHelper::getParamData(), $this->user->email);

            $pdf = new PDFGenerator();
            $pdf->loadHtmlFromPhpFile('Employee/AttendancePdf', $data);
            $pdf->setPaper('A4', 'portrait');
            $pdf->render();

            $names = [];
            foreach (UrlHelper::getParamData() as $key => $value) {
                if ($value != '') {
                    $names[] = $key;
                }
            }

            $pdf->stream('attendance-filter-by-' . implode('-', $names) . '.pdf');
        } catch (\Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function viewAttendance()
    {
        View::render(
            'Employee/Attendance',
            $this->user,
            'Attendance',
            isNeedCssJsFileForFilterData: true,
            isNeedSessionFlash: true,
            data: $this->employeeRepository->findAttendance(UrlHelper::getParamData(), $this->user->email)
        );
    }

    public function DownloadPdfContracts()
    {
        try {
            $data = $this->employeeRepository->findContracts(UrlHelper::getParamData(), $this->user->email);

            $pdf = new PDFGenerator();
            $pdf->loadHtmlFromPhpFile('Employee/ContractsPdf', $data);
            $pdf->setPaper('A4', 'portrait');
            $pdf->render();

            $names = [];
            foreach (UrlHelper::getParamData() as $key => $value) {
                if ($value != '') {
                    $names[] = $key;
                }
            }

            $pdf->stream('contracts-filter-by-' . implode('-', $names) . '.pdf');
        } catch (\Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function viewContracts()
    {
        View::render(
            'Employee/Contracts',
            $this->user,
            'Contract',
            isNeedCssJsFileForFilterData: true,
            data: $this->employeeRepository->findContracts(UrlHelper::getParamData(), $this->user->email)
        );
    }

    public function DownloadPdfLeaveRequests()
    {
        try {
            $data = $this->employeeRepository->findLeaveRequests(UrlHelper::getParamData(), $this->user->email);

            $pdf = new PDFGenerator();
            $pdf->loadHtmlFromPhpFile('Employee/LeaveRequestsPdf', $data);
            $pdf->setPaper('A4', 'portrait');
            $pdf->render();

            $names = [];
            foreach (UrlHelper::getParamData() as $key => $value) {
                if ($value != '') {
                    $names[] = $key;
                }
            }

            $pdf->stream('leave-requests-filter-by-' . implode('-', $names) . '.pdf');
        } catch (\Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function viewLeaveRequests()
    {
        View::render(
            'Employee/LeaveRequests',
            $this->user,
            'Leave Request',
            isNeedCssJsFileForFilterData: true,
            data: $this->employeeRepository->findLeaveRequests(UrlHelper::getParamData(), $this->user->email)
        );
    }

    public function DownloadPdfOvertime()
    {
        try {
            $data = $this->employeeRepository->findOvertime(UrlHelper::getParamData(), $this->user->email);

            $pdf = new PDFGenerator();
            $pdf->loadHtmlFromPhpFile('Employee/OvertimePdf', $data);
            $pdf->setPaper('A4', 'portrait');
            $pdf->render();

            $names = [];
            foreach (UrlHelper::getParamData() as $key => $value) {
                if ($value != '') {
                    $names[] = $key;
                }
            }

            $pdf->stream('overtime-filter-by-' . implode('-', $names) . '.pdf');
        } catch (\Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function viewOvertime()
    {
        View::render(
            'Employee/Overtime',
            $this->user,
            'Overtime',
            isNeedCssJsFileForFilterData: true,
            data: $this->employeeRepository->findOvertime(UrlHelper::getParamData(), $this->user->email)
        );
    }

    public function DownloadPdfPayrolls()
    {
        try {
            $data = $this->employeeRepository->findPayrolls(UrlHelper::getParamData(), $this->user->email);

            $pdf = new PDFGenerator();
            $pdf->loadHtmlFromPhpFile('Employee/PayrollsPdf', $data);
            $pdf->setPaper('A4', 'portrait');
            $pdf->render();

            $names = [];
            foreach (UrlHelper::getParamData() as $key => $value) {
                if ($value != '') {
                    $names[] = $key;
                }
            }

            $pdf->stream('payrolls-filter-by-' . implode('-', $names) . '.pdf');
        } catch (\Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function viewPayrolls()
    {
        View::render(
            'Employee/Payrolls',
            $this->user,
            'Payrolls',
            isNeedCssJsFileForFilterData: true,
            data: $this->employeeRepository->findPayrolls(UrlHelper::getParamData(), $this->user->email)
        );
    }

    public function DownloadPdfProjectAssignments()
    {
        try {
            $data = $this->employeeRepository->findProjectAssignments(UrlHelper::getParamData(), $this->user->email);

            $pdf = new PDFGenerator();
            $pdf->loadHtmlFromPhpFile('Employee/ProjectAssignmentsPdf', $data);
            $pdf->setPaper('A4', 'portrait');
            $pdf->render();

            $names = [];
            foreach (UrlHelper::getParamData() as $key => $value) {
                if ($value != '') {
                    $names[] = $key;
                }
            }

            $pdf->stream('project-assignments-filter-by-' . implode('-', $names) . '.pdf');
        } catch (\Exception $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }

    public function viewProjectAssignments()
    {
        View::render(
            'Employee/ProjectAssignments',
            $this->user,
            'Project Assignments',
            isNeedCssJsFileForFilterData: true,
            data: $this->employeeRepository->findProjectAssignments(UrlHelper::getParamData(), $this->user->email)
        );
    }
}
