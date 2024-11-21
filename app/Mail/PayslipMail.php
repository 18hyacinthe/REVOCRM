<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Payslip;
use App\Models\Employee;

class PayslipMail extends Mailable
{
    use Queueable, SerializesModels;

    public $employee;
    public $payslip;
    public $pdfContent;

    /**
     * Create a new message instance.
     *
     * @param Employee $employee
     * @param Payslip $payslip
     * @param string $pdfContent
     * @return void
     */
    public function __construct(Employee $employee, Payslip $payslip, $pdfContent)
    {
        $this->employee = $employee;
        $this->payslip = $payslip;
        $this->pdfContent = $pdfContent;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.payslip')
                    ->subject('Your Payslip for ' . $this->payslip->salary_month)
                    ->attachData($this->pdfContent, 'payslip.pdf', [
                        'mime' => 'application/pdf',
                    ]);
    }
}
