<?php

namespace App\Http\Controllers\API;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Http\Requests\GetAllMessageRequest;
use App\Http\Requests\SendMessageRequest;
use App\Models\Message;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Kreait\Firebase\Messaging\MessageData;
use App\Http\Middleware\ApiKeyMiddleware;

class ChatController extends Controller
{
    public function __construct()
    {
        // $this->middleware(ApiKeyMiddleware::class);
    }

    public function getIdChat(GetAllMessageRequest $request) {
        $data = $request->validated();

        $partisipanId = DB::table('user')
                        ->select('id_user')
                        ->where('user.id_kantin', '=', $data['id_kantin'])
                        ->first();

        $idChat = DB::table('conversations')
                ->select('id')
                ->where('conversations.id_transaksi', '=', $data['id_transaksi'])
                ->where('conversations.id_partisipan', '=', $partisipanId->id_user)
                ->first();

        return response()->json(["Message" => "Success", "id" => $idChat->id]);
    }

    public function getIdChatKurir(Request $request)
    {
        $idChat = DB::table('conversations')
                ->select('id')
                ->where('conversations.id_transaksi', '=', $request->id_transaksi)
                ->where('conversations.id_partisipan', '=', $request->id_kurir)
                ->first();

        return response()->json(["Message" => "Success", "id" => $idChat->id]);
    }

    public function getAllMessage($id)
    {
        
        $datas = DB::table('conversations')
                ->Join('messages', 'conversations.id', '=', 'messages.conversation_id')
                ->select('messages.*')
                ->where('conversations.id', '=', $id)
                ->orderBy('messages.created_at', 'desc') 
                ->get();

        return response()->json(["Message" => "Success", "data" => $datas]);
    }

    public function SendMessage(SendMessageRequest $request)
    {
        $data = $request->validated();

        $message = Message::create([
            'conversation_id' => $data['conversation_id'],
            'id_pengirim' => $data['id_pengirim'],
            'tipe_pengirim' => $data['tipe_pengirim'],
            'pesan' => $data['pesan']
        ]);

        event(new MessageSent($message));

        return response()->json(["Message" => "Message Has Been Send"], 200);
    }
}
