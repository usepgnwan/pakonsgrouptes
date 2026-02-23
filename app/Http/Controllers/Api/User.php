<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User as Muser;
use App\Http\Helpers\Response as ResponseApi;
use Symfony\Component\HttpKernel\Exception\ModelNotFoundException ;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
class User extends Controller
{
    use ResponseApi;
    /**
     * @OA\Get(
     *     path="/user",
     *     tags={"User"},
     *     summary="list User.",
     *     description="list User.", 
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         required=false,
     *         description="Nomor halaman untuk pagination"
     *     ),
     *     @OA\Parameter(
     *         name="limit",
     *         in="query",
     *         required=false,
     *         description="Jumlah data per halaman"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Data Berhasil di ambil",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example=true),
     *             @OA\Property(property="message", type="string", example="Data Berhasil di ambil")
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="X-api-token",
     *         in="header",
     *         required=true,
     *         description="Secretkey",
     *         @OA\Schema(type="string", example="Ap45_p4k0nSGr0up")
     * ),
     * )
     */
    public function index(Request $request)
    {
        try { 
            $page = (int) $request->input('page', 1);
            $limit = (int) $request->input('limit', 10); 
            $offset = ($page - 1) * $limit; 
            $data = Muser::query()
                ->offset($offset)
                ->limit($limit)
                ->get();
            $total = Muser::count();
            $results = [ 
                        'data' => $data,
                        'meta' => [
                            'current_page' => $page,
                            'per_page' => $limit,
                            'total' => $total,
                            'last_page' => ceil($total / $limit),
                        ]
                    ];
                    
            return $this->responseapi("Data User",true,200, $results);
        } catch (\Illuminate\Database\QueryException $e) { 
            return $this->responseapi($e->getMessage(),false,500 );
        } catch (\Throwable $e) { 
            return $this->responseapi($e->getMessage(),false,500 );
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

  /**
     * @OA\Post(
     *     path="/user/",
     *     tags={"User"},
     *     summary="Registrasi",
     *     description="Registrasi", 
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password","password_confirmation","name"},
     *             @OA\Property(property="name", type="string", example="test"),
     *             @OA\Property(property="email", type="string", example="test@example.com"),
     *             @OA\Property(property="password", type="string", example="password"),
     *             @OA\Property(property="password_confirmation", type="string", example="password"),
     * 
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="X-api-token",
     *         in="header",
     *         required=true,
     *         description="Secretkey",
     *         @OA\Schema(type="string", example="Ap45_p4k0nSGr0up")
     *      ),
     *     @OA\Response(
     *         response=200,
     *         description="Data Berhasil di edit",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example=true),
     *             @OA\Property(property="message", type="string", example="Data Berhasil di edit")
     *         )
     *     ),
     * )
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email', 
                'unique:users,email'
            ],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        if ($validator->fails()) {
            return $this->responseapi("Validation failed.", false, 422, $validator->errors());
        }
        $data = $validator->validated();
        $data['password'] =   Hash::make($data['password']); 
        $user = Muser::create($data);
        return $this->responseapi("Data User",true,200, $user); 
    }

  /**
     * @OA\Get(
     *     path="/user/{id}",
     *     tags={"User"},
     *     summary="User",
     *     description="detail User.", 
     *     @OA\Response(
     *         response=200,
     *         description="Data Berhasil di ambil",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example=true),
     *             @OA\Property(property="message", type="string", example="Data Berhasil di ambil")
     *         )
     *     ),
     *    @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="id user fetch the details",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="X-api-token",
     *         in="header",
     *         required=true,
     *         description="Secretkey",
     *         @OA\Schema(type="string", example="Ap45_p4k0nSGr0up")
     * ),
     * )
     */
    public function show(string $id)
    { 
        $user = Muser::find($id);  
        if (is_null($user)) { 
            return $this->responseapi("User tidak ditemukan",true,404, $user); 
        }
        return $this->responseapi("Data User",true,200, $user); 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

  /**
     * @OA\Put(
     *     path="/user/{id}",
     *     tags={"User"},
     *     summary="update User",
     *     description="update User", 
     *    @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="id user fetch the details",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password"},
     *             @OA\Property(property="name", type="string", example="test"),
     *             @OA\Property(property="email", type="string", example="test@example.com"),
     *             @OA\Property(property="password", type="string", example="password"),
     *             @OA\Property(property="password_confirmation", type="string", example="password"),
     * 
     *         )
     *     ),
     *     @OA\Parameter(
     *         name="X-api-token",
     *         in="header",
     *         required=true,
     *         description="Secretkey",
     *         @OA\Schema(type="string", example="Ap45_p4k0nSGr0up")
     *      ),
     *     @OA\Response(
     *         response=200,
     *         description="Data Berhasil di edit",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example=true),
     *             @OA\Property(property="message", type="string", example="Data Berhasil di edit")
     *         )
     *     ),
     * )
     */
    public function update(Request $request, string $id)
    {
 

        $user = Muser::find($id);  
        if (is_null($user)) { 
            return $this->responseapi("User tidak ditemukan",true,404, $user); 
        }
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
                'password' => ['required', 'confirmed', 'min:8'],
            ] 
        ]);

        if ($validator->fails()) {
            return $this->responseapi("Validation failed.", false, 422, $validator->errors());
        }

        if ($validator->fails()) {
           return $this->responseapi("Validation failed.",false,400, $validator->errors());
        }
        $user->fill($request->all());
        $user->save();

        return $this->responseapi("Data User",true,200, $user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
