<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\RolesAccess;
use App\Models\View;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Api\Base\ApiController;
use App\Services\LogServiceInterface;
use Illuminate\Support\Facades\Validator;
use DataTables;

class PrincipalController extends ApiController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getPermissions()
    {
        $user = User::select('users.name AS username', 'roles.name AS rolename', 'views.name AS viewname')
        ->join('roles', 'roles.id', 'users.role_id')
        ->join('roles_access', 'roles_access.role_id', 'roles.id')
        ->join('views', 'views.id', 'roles_access.view_id')
        ->orderBy('users.name', 'desc')
        ->orderBy('views.name', 'desc')
        ->get();

        return response()->json(['userlist' => $user], 200);
    }

    public function getRoleByUser($usuarioId)
    {
        $permissions = User::select('users.name AS nombre_usuario', 'roles.name AS nombre_rol', 'views.name AS nombre_vista')
        ->join('roles', 'users.role_id', '=', 'roles.id')
        ->join('roles_access', 'roles.id', '=', 'roles_access.role_id')
        ->join('views', 'roles_access.view_id', '=', 'views.id')
        ->where('users.id', $usuarioId)
        ->select(
            'users.name as user_name',
            'roles.name as role_name',
            'views.name as view_name',
            'roles_access.permission'
        )
        ->get();

        return response()->json([
            'user_id' => $usuarioId,
            'permissions' => $permissions
        ], 200);
    }

    public function addPermissions(Request $request, $usuarioId)
    {
        $user = User::find($usuarioId);
        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $role_id = $user->role_id;
        $viewIds = collect($request->input('permissions'))->pluck('view_id')->all();

        $viewsCount = View::whereIn('id', $viewIds)->count();
        if ($viewsCount !== count($viewIds)) {
            return response()->json(['message' => 'Una o más pantallas no existen'], 400);
        }

        $existing = RolesAccess::where('role_id', $role_id)
            ->whereIn('view_id', $viewIds)
            ->pluck('view_id')
            ->all();

        $alreadyAssigned = [];
        $toInsert = [];

        foreach ($request->input('permissions') as $perm) {
            if (in_array($perm['view_id'], $existing)) {
                $alreadyAssigned[] = $perm['view_id'];
            } else {
                $toInsert[] = [
                    'role_id'    => $role_id,
                    'view_id'    => $perm['view_id'],
                    'permission' => $perm['permission']
                ];
            }
        }

        if (!empty($toInsert)) {
            RolesAccess::insert($toInsert);
        }

        if (empty($toInsert)) {
            return response()->json(['message' => 'Todos los permisos ya estaban asignados.', 'already_assigned' => $alreadyAssigned], 200);
        } elseif (!empty($alreadyAssigned)) {
            return response()->json([
                'message' => 'Algunos permisos ya estaban asignados, otros se agregaron.',
                'added' => $toInsert,
                'already_assigned' => $alreadyAssigned
            ], 201);
        } else {
            return response()->json(['message' => 'Permisos agregados correctamente.', 'added' => $toInsert], 201);
        }
    }

    public function updatePermission(Request $request, $usuarioId)
    {
        $user = User::find($usuarioId);
        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $role_id = $user->role_id;
        $view_id = $request->input('view_id');

        $perm = RolesAccess::where('role_id', $role_id)
            ->where('view_id', $view_id)
            ->first();

        if (!$perm) {
            return response()->json(['message' => 'El usuario no tiene permiso para esta pantalla'], 400);
        }

        RolesAccess::where('role_id', $role_id)
        ->where('view_id', $view_id)
        ->update(['permission' => $request->input('permission')]);

        return response()->json(['message' => 'Permiso actualizado correctamente']);
    }

    public function deletePermission($id, $view_id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $role_id = $user->role_id;

       $deleted = RolesAccess::where('role_id', $role_id)
        ->where('view_id', $view_id)
        ->delete();

        if (!$deleted) {
            return response()->json(['message' => 'El usuario no tiene permiso para esta pantalla'], 400);
        }

        return response()->json(['message' => 'Permiso eliminado correctamente']);
    }
}
?>