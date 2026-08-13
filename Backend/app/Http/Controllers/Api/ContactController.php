<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'    => 'required|string|max:120',
            'email'   => 'required|email|max:160',
            'phone'   => 'nullable|string|max:30',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:5000',
        ]);

        $data['status']     = 'moi';
        $data['ip']         = $request->ip();
        $data['user_agent'] = substr($request->userAgent() ?? '', 0, 250);

        $contact = ContactMessage::create($data);

        $this->notifyAdmins($contact);

        return response()->json([
            'message' => 'Cảm ơn bạn đã gửi phản ánh, kiến nghị. Chúng tôi sẽ phản hồi trong thời gian sớm nhất.',
        ], 201);
    }

    /**
     * Báo cho hộp thư của cơ quan. Gửi thất bại thì chỉ ghi log —
     * phản ánh đã lưu vào CSDL nên không được để mất dữ liệu vì lỗi SMTP.
     */
    private function notifyAdmins(ContactMessage $contact): void
    {
        $to = SiteSetting::get('email') ?: config('mail.from.address');

        if (! $to) {
            return;
        }

        $body = <<<TEXT
        Có phản ánh, kiến nghị mới gửi qua Cổng thông tin điện tử.

        Người gửi : {$contact->name}
        Email     : {$contact->email}
        Điện thoại: {$contact->phone}
        Chủ đề    : {$contact->subject}
        Thời điểm : {$contact->created_at?->format('d/m/Y H:i')}
        IP        : {$contact->ip}

        Nội dung:
        {$contact->message}

        Xem và xử lý trong khu quản trị, mục "Phản ánh, kiến nghị".
        TEXT;

        try {
            Mail::raw($body, function ($mail) use ($to, $contact) {
                $mail->to($to)
                    ->replyTo($contact->email, $contact->name)
                    ->subject('[Phản ánh] ' . $contact->subject);
            });
        } catch (\Throwable $e) {
            Log::warning('Không gửi được thư báo phản ánh mới', [
                'contact_id' => $contact->id,
                'message'    => $e->getMessage(),
            ]);
        }
    }
}
