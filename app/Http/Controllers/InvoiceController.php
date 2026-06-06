<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\InvoiceService;
use App\Repositories\InvoiceRepository;
use App\Traits\JsonResponseTrait;
use App\Http\Requests\InvoiceRequest;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Log;

class InvoiceController extends Controller
{
    use JsonResponseTrait;

    public function __construct(
        private InvoiceService $service,
        private InvoiceRepository $repo
    ) {}

    // POS create invoice
    public function store(InvoiceRequest $request)
    {
        $pos = $request->attributes->get('pos');
        $uuid = $this->service->createFromPOS($request->all(), $pos);

        // $url = "invoice.test/claim/" . $uuid;
        // $url = "images.google.com/" . $uuid;
        $url = "images.google.com/" ;


        $result = Process::path(base_path())->run([
            'python',
            'scripts/delete_write.py',
            '--url',
            $url
        ]);

        if ($result->successful()) {
            $message = "NFC write successful";

            Log::info('NFC write success', [
                'uuid' => $uuid,
                'output' => $result->output()
            ]);

        } else {
            $message = "NFC write failed ";

            Log::error('NFC write failed', [
                'uuid' => $uuid,
                'error' => $result->errorOutput(),
                'exit_code' => $result->exitCode()
            ]);
        }
       
        return $this->success(['uuid' => $uuid], $message, 201);
    }

    // Get my invoices (token)
    public function myInvoices(Request $request)
    {
        $invoices = $this->repo->getByUserId($request->user()->id);
        return $this->success($invoices, 201);
    }

    // Get invoices by user id
    public function byUser($id)
    {
        $invoices = $this->repo->getByUserId($id);
        return $this->success($invoices, 201);
    }

    // Get by ID
    public function showById($id)
    {
        $invoice = $this->repo->findById($id);
        if ($invoice->user_id !== auth()->id() || $invoice->claimed === false) {
            return $this->error('Unauthorized, the invoice is not yours', 403);
        }
        return $this->success($invoice, 201);
    }

    // Get by UUID
    public function showByUuid($uuid)
    {
        $invoice = $this->repo->findByUuid($uuid);
        return $this->success($invoice, 201);
    }

    // Get user invoice list by token 
    public function userInvoices(Request $request)
    {
        $invoices = $this->repo->userInvoices($request->user()->id);
        return $this->success($invoices, 201);
    }

    // Claim invoice
    public function claim(Request $request)
    {
        $invoice = $this->service->claimInvoice($request->input('uuid'), $request->user()->id);
        return $this->success($invoice, 'Invoice claimed successfully', 201);
    }

    // Update invoice
    public function update(Request $request, $id)
    {
        $invoice = $this->repo->findById($id);
        $invoice = $this->repo->update($invoice, $request->all());
        return $this->success($invoice, 201);
    }

    // Delete invoice
    public function destroy($id)
    {
        $invoice = $this->repo->findById($id);
        $this->repo->delete($invoice);

        return $this->success(['message' => 'Deleted'], 201);
    }
}
