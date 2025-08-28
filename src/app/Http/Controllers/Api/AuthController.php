<?php

namespace App\Http\Api;

use App\AppModels\ApiModel;
use App\AppModels\TokenModel;
use App\Core\AuthModeEnum;
use App\Core\GenderEnum;
use App\Core\UserTypeEnum;
use App\Core\AuditActionEnum;
use App\Http\Api\Base\ApiController;
use App\Models\User;
use App\Models\AuditLog;
use App\Repositories\UserRepositoryInterface;
use App\Services\LogServiceInterface;
use DateTime;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Helpers\AppHelper;
use App\Helpers\MediaHelper;
use App\Core\MediaObjectTypeEnum;
use Throwable;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends ApiController
{
    private UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository,
                                LogServiceInterface     $logger)
    {
        parent::__construct($logger);

        $this->userRepository = $userRepository;
    }
   
    public function login(Request $request): JsonResponse
    {
        $response = new ApiModel();
        $response->setSuccess();

        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) 
        {
            $auth_token = $request->user()->createToken('auth_token');

            $token = new TokenModel();
            $token->setAccessToken($auth_token->plainTextToken);
            $token->setTokenType('Bearer');

            AuditLog::create([
                'detail' => "login of user " . auth()->user()->username,
                'action' => AuditActionEnum::Login,
                'user_id' => auth()->user()->id,
                'created_at' => now(),
                'active' => 1
            ]);

            $response->setData($token);
        } 
        else
        {
            $response->setError("Invalid user or password...");
        }

        return response()->json($response);
    }

    public function register(Request $request): JsonResponse
    {
        $response = new ApiModel();
        $response->setSuccess();

        $validator = $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'birthday' => ['required', 'date'],
            'parents_email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
            // 'user_type_id' => ['required'],
        ]);

        try {

            $db0 = $this->userRepository->whereUsername($request->username);

            if(!empty($db0))
            {
                $error = "Username registered.";
                $response->setError($error);
            }
            else
            {
                $db = new User();

                $db->password = Hash::make($request->password);
                $db->username = $request->username;
                $db->parents_email = $request->parents_email;
                $db->birthday = $request->birthday;
                $db->created_at = now();
                $db->active = 1;
                $db->avatar = "/images/shared/no-image-available.png";
                // $db->user_type_id = $request->user_type_id;

    
                $this->userRepository->save($db);
            }
        } catch (Throwable $ex) {
            $response->setError($ex->getMessage());
        }

        return response()->json($response);
    }

    public function sign_out(Request $request): JsonResponse
    {
        $response = new ApiModel();
        $response->setSuccess();

        if (Auth::check()) {
            AuditLog::create([
                'detail' => "logout of user " . auth()->user()->username,
                'action' => AuditActionEnum::Logout,
                'user_id' => auth()->user()->id,
                'created_at' => now(),
                'active' => 1
            ]);

            PersonalAccessToken::findToken($request->bearerToken())->delete();

            // $token = Auth::user()->currentAccessToken();
            // $token->delete();
        } else
            $response->setError();

        return response()->json($response);

        // Revoke all tokens...
        //$user->tokens()->delete();

        // Revoke the token that was used to authenticate the current request...
        //$request->user()->currentAccessToken()->delete();

        // Revoke a specific token...
        //$user->tokens()->where('id', $tokenId)->delete();

    }
}