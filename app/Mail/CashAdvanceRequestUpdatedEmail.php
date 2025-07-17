<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CashAdvanceRequestUpdatedEmail extends Mailable
{
    use Queueable, SerializesModels;

   public $cashAdvance;
    public $requestUrl;
    public function __construct($cashAdvance, $requestUrl)
    {
        $this->cashAdvance = $cashAdvance;
        $this->requestUrl = $requestUrl;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Cash Advance Approval Request - ' . $this->cashAdvance->proj_ref_id)
            ->view('EmailTemplate.Cash-Approval-Request-Email-Updated')
            ->with([
                'record' => $this->cashAdvance,
                'approveUrl' => $this->requestUrl['approve'],
                'disapproveUrl' => $this->requestUrl['disapprove'],
                'viewUrl' => $this->requestUrl['approvalRequestView']
            ]);
    }
}
