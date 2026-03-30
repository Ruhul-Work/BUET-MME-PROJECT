<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class ContactController extends Controller
{
    public function index()
    {

        return view('backend.modules.contact.index');
    }

     public function listAjax(Request $request)
    {
        $columns   = ['id', 'name', 'email', 'phone', 'subject', 'message'];
        $draw      = (int) $request->input('draw');
        $start     = (int) $request->input('start', 0);
        $length    = (int) $request->input('length', 10);
        $orderIdx  = (int) $request->input('order.0.column', 0);
        $orderDir  = strtolower($request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $searchVal = trim($request->input('search.value', ''));

        // base query
        $base = Contact::query()
            ->select(['id', 'name', 'email', 'phone', 'subject', 'message']);

        $total = (clone $base)->count();

        // search
        if ($searchVal !== '') {
            $base->where(function ($q) use ($searchVal) {
                $q->where('name', 'like', "%{$searchVal}%")
                    ->orWhere('email', 'like', "%{$searchVal}%")
                    ->orWhere('phone', 'like', "%{$searchVal}%")
                    ->orWhere('subject', 'like', "%{$searchVal}%")
                    ->orWhere('message', 'like', "%{$searchVal}%");
            });
        }

        $filtered = (clone $base)->count();

        $orderCol = $columns[$orderIdx] ?? 'id';

        $rows = $base->orderBy($orderCol, $orderDir)
            ->skip($start)->take($length)->get();

        $data = [];
        foreach ($rows as $contact) {
            $nameCol = '<strong>' . e($contact->name) . '</strong><br>';

            $email  = e($contact->email ?? '—');
            $phone = e($contact->phone ?? '—');
            $subCol = e($contact->subject ?? '—');

            $msgCol = $contact->message;


            //$editUrl   = route('faculty.edit', $contact->id);
            $deleteUrl = route('contact.destroy', $contact->id);

            $actions = '<div class="d-inline-flex justify-content-end gap-1 w-100">
            <a href="#"
                class="w-32-px h-32-px rounded-circle d-inline-flex align-items-center justify-content-center
                bg-danger-focus text-danger-main btn-contact-delete"
                data-id="' . $contact->id . '"
                data-url="' . $deleteUrl . '"
                title="Delete">
                <iconify-icon icon="mdi:delete"></iconify-icon>
            </a>
        </div>';

            $data[] = [
                $contact->id,
                $nameCol,
                $email,
                $phone,
                $subCol,
                $msgCol,
                $actions,
            ];
        }

        return response()->json([
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $data,
        ]);
    }

 public function destroy($id)
    {

        $contact = Contact::findOrFail($id);

        $contact->delete();
        return response()->json(['message' => 'contact deleted successfully', 'success' => true], 200);
    }


    //  public function updateStatus(Request $request)
    // {
    //     $id = $request->id;
    //     $contact = Contact::findOrFail($id);


    //     $contact->save();

    //     return response()->json(['message' => 'contact read status updated successfully'], 200);
    // }

}
