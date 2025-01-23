<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function Chat(Request $request): View
    {
        return view('chat', [
            'user' => $request->user(),
        ]);
    }

    public function MessageCreat(Request $request)
    {
        $request->validate([
            'receiver_id' => ['required', 'integer'],
            'message' => ['required', 'string', 'max:255'],
        ]);
        $user = $request->user();
        $user_id = $user->id;

        if ($request->input('receiver_id') != $user_id) {

            if ($user->role == 'consumer') {
                $service_provider_id = $request->input('receiver_id');
                $consumer_id = $user_id;
            } else {
                $consumer_id = $request->input('receiver_id');
                $service_provider_id = $user_id;
            }


            try {
                $data = Chat::create([
                    'consumer_id' => $consumer_id,
                    'service_provider_id' => $service_provider_id,
                    'sender_id' => $user_id,
                    'receiver_id' => $request->input('receiver_id'),
                    'message' => $request->input('message')
                ]);
                return 'success';
            } catch (\Exception $e) {
                return $e;
            }
        }else{
            return "no need to chat just talk your self";
        }
    }

    public function GetMessageByReceiverId(Request $request)
    {
        try {
//            $request->validate([
//                'receiver_id'=>['required','integer','exists:users,id'],
//            ]);
//           $request->receiver_id;

            $user = $request->user();
            $user_id = $user->id;
            $receiver_id = $request->receiver_id;
//            $data=Chat::where('sender_id',$user_id && 'receiver_id',$request->receiver_id)->where('sender_id',$request->receiver_id && 'sender_id',$request->receiver_id)->get();
            $data = Chat::where(function ($query) use ($user_id, $receiver_id) {
                $query->where('sender_id', $user_id)
                    ->where('receiver_id', $receiver_id);
            })->orWhere(function ($query) use ($user_id, $receiver_id) {
                $query->where('sender_id', $receiver_id)
                    ->where('receiver_id', $user_id);
            })->get();

            return $data;

        } catch (\Exception $e) {
            return $e;
        }

    }


}
