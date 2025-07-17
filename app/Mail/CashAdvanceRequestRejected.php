<?php

namespace App\Mail;

use App\Models\tbl_cash_advance_request;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CashAdvanceRequestRejected extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $record;
    public $requestUrl;
    public $role;
    public $rejectionReason;
    public function __construct(tbl_cash_advance_request $record, $requestUrl, $role, $rejectionReason = null)
    {
        $this->record = $record;
        $this->requestUrl = $requestUrl;
        $this->role = $role;
        $this->rejectionReason = $rejectionReason;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
         return $this->subject('Cash Advance Request Rejected - ' . $this->record->proj_ref_id)
        ->view('EmailTemplate.Cash-Approval-Request-Email-Rejected')
        ->with([
            'record' => $this->record,
            'approveUrl' => $this->requestUrl['approve'],
            'disapproveUrl' => $this->requestUrl['disapprove'],
            'rejectUrl' => $this->requestUrl['reject'],
            'viewUrl' => $this->requestUrl['approvalRequestView'],
            'role' => $this->role,
            'rejectionReason' => $this->rejectionReason,
        ]);
    }
}
