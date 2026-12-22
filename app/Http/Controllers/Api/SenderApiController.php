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
    public function notfound(): JsonResponse
    {
        return response()->json(['message' => 'Not found'], 404);
    }

    public function send(
        SendEmailRequest $request,
        Service $service,
        LogService $logService,
        EmailService $emailService
    ): JsonResponse {
 
        $email = new Email();
        $email->setService($service);
        $email->createContent($request->data);
        $email->setTransactionId($request->transaction_id);

        $transactionId = $email->getTransactionId();

        $logService->log(
            $request,
            $email->getSensitiveKeys(),
            $transactionId,
            $service->id,
            $request->user()
        );

        $receipt = (new Receipt())
            ->setToEmails($email->getEmailsFromRequest($request->to))
            ->setGroupEmails($service->contactGroups()->with('contacts')->get());

        $emailService->sendQueue($receipt, $email);

        return response()->json([
            'message' => 'The email saved to queue',
            'queue_id' => $transactionId,
        ], 201);
    }
}
