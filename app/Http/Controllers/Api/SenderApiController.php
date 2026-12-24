<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Receipt;
use App\Helpers\Email;
use App\Http\Requests\SendEmailRequest;
use App\Models\Service;
use App\Services\EmailService;
use App\Services\LogService;
use Illuminate\Http\JsonResponse;

class SenderApiController extends ApiController
{
    public function send(
        SendEmailRequest $request,
        Service $service,
        LogService $logService,
        EmailService $emailService
    ): JsonResponse {

        $validated = $request->validated();

        $email = new Email;
        $email->setService($service);
        $email->createContent($validated['data']);
        $email->setTransactionId($validated['transaction_id'] ?? null);

        $transactionId = $email->getTransactionId();

        $logService->log(
            $request,
            $email->getSensitiveKeys(),
            $transactionId,
            $service->id,
            $request->user()
        );

        $receipt = (new Receipt)
            ->setToEmails($email->getEmailsFromRequest($validated['to']))
            ->setGroupEmails($service->contactGroups()->with('contacts')->get());

        $emailService->sendQueue($receipt, $email);

        return response()->json([
            'message' => 'The email saved to queue',
            'queue_id' => $transactionId,
        ], 202);
    }
}
