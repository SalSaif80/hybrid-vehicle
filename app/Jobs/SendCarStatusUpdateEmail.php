<?php

namespace App\Jobs;

use App\Models\Car;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendCarStatusUpdateEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $email;
    protected $car;
    protected $messageContent;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($email, Car $car, $messageContent)
    {
        $this->email = $email;
        $this->car = $car;
        $this->messageContent = $messageContent;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Pass the car and message content to the view
        Mail::send(
            'emails.car_status',
            [
                'car' => $this->car,
                'message_content' => $this->messageContent,
            ],
            function ($message) {
                $message->to($this->email)->subject('تحديث حالة السيارة');
            },
        );
    }
}
