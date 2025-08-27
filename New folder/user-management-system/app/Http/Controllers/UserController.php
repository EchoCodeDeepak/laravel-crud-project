<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index');
    }

    public function store(Request $request)
    {
        // Server-side validation
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'contact_no' => 'required|string|max:15',
            'address' => 'required|string',
            'dob' => 'required|date',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ]);
        }

        try {
            $profilePicture = null;
            
            // Handle profile picture upload
            if ($request->hasFile('profile_picture')) {
                $file = $request->file('profile_picture');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/profiles'), $filename);
                $profilePicture = 'uploads/profiles/' . $filename;
            }

            // Insert user using DB facade
            DB::table('users')->insert([
                'profile_picture' => $profilePicture,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'username' => $request->username,
                'address' => $request->address,
                'email' => $request->email,
                'contact_no' => $request->contact_no,
                'dob' => $request->dob,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'User created successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating user: ' . $e->getMessage()
            ]);
        }
    }

    public function getAllUsers()
    {
        try {
            $users = DB::table('users')
                ->select('id', 'profile_picture', 'first_name', 'last_name', 
                        'username', 'address', 'email', 'contact_no', 'dob')
                ->orderBy('created_at', 'desc')
                ->get();

            // Calculate age for each user
            $userData = $users->map(function ($user) {
                $dob = Carbon::parse($user->dob);
                $age = $dob->diffInYears(Carbon::now());
                
                return [
                    'id' => $user->id,
                    'profile_picture' => $user->profile_picture ? asset($user->profile_picture) : null,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'username' => $user->username,
                    'address' => $user->address,
                    'email' => $user->email,
                    'contact_no' => $user->contact_no,
                    'dob' => $user->dob,
                    'age' => $age,
                    'actions' => '<button class="btn btn-sm btn-primary edit-btn" data-id="'.$user->id.'">Edit</button> 
                                <button class="btn btn-sm btn-danger delete-btn" data-id="'.$user->id.'">Delete</button>'
                ];
            });

            return response()->json($userData);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching users: ' . $e->getMessage()
            ]);
        }
    }

    public function show($id)
    {
        try {
            $user = DB::table('users')->where('id', $id)->first();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ]);
            }

            return response()->json([
                'success' => true,
                'user' => $user
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching user: ' . $e->getMessage()
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        // Server-side validation
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'contact_no' => 'required|string|max:15',
            'address' => 'required|string',
            'dob' => 'required|date',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ]);
        }

        try {
            // Get current user data
            $currentUser = DB::table('users')->where('id', $id)->first();
            
            if (!$currentUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ]);
            }

            $profilePicture = $currentUser->profile_picture;
            
            // Handle profile picture upload
            if ($request->hasFile('profile_picture')) {
                // Delete old profile picture if exists
                if ($profilePicture && file_exists(public_path($profilePicture))) {
                    unlink(public_path($profilePicture));
                }
                
                $file = $request->file('profile_picture');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/profiles'), $filename);
                $profilePicture = 'uploads/profiles/' . $filename;
            }

            // Update user using DB facade
            DB::table('users')->where('id', $id)->update([
                'profile_picture' => $profilePicture,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'username' => $request->username,
                'address' => $request->address,
                'email' => $request->email,
                'contact_no' => $request->contact_no,
                'dob' => $request->dob,
                'updated_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'User updated successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating user: ' . $e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        try {
            // Get user data to delete profile picture
            $user = DB::table('users')->where('id', $id)->first();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ]);
            }

            // Delete profile picture if exists
            if ($user->profile_picture && file_exists(public_path($user->profile_picture))) {
                unlink(public_path($user->profile_picture));
            }

            // Delete user using DB facade
            DB::table('users')->where('id', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting user: ' . $e->getMessage()
            ]);
        }
    }
}