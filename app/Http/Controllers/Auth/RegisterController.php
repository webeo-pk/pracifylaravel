<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;


class RegisterController extends Controller
{

    public function showRegistrationForm()
    {
        $adminCount = User::where('role', 'admin')->count();
        return view('auth.register', compact('adminCount'));
    }

    public function register(Request $request)
    {
        Log::info('Registration attempt started', $request->all());

        $role = $request->role;
        $adminCount = User::where('role', 'admin')->count();

        // Base validation
        $rules = [
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'password' => 'required|min:8|confirmed',
            'gender' => 'required|in:male,female,other',
            'role' => 'required|in:student,teacher,admin,organization', // Fixed role names
        ];

        // Role-specific rules
        switch ($role) {
            case 'teacher':
                $rules = array_merge($rules, [
                    'qualification' => 'required|in:bachelor,master,phd',
                    'nic_number' => 'required|unique:users',
                    'nic_front' => 'required|image|max:2048',
                    'nic_back' => 'required|image|max:2048',
                    'address' => 'required|max:500',
                ]);
                break;

            case 'organization':
                $rules = array_merge($rules, [
                    'company_name' => 'required|max:255',
                    'website' => 'required|url',
                    'representative_role' => 'required|in:ceo,hr,employee',
                    'nic_number' => 'required|unique:users',
                    'cnic_front' => 'required|image|max:2048',
                    'cnic_back' => 'required|image|max:2048',
                    'address' => 'required|max:500', // Added address
                ]);
                break;

            case 'admin':
                if ($adminCount >= 3) {
                    return redirect()->back()
                        ->withErrors(['role' => 'Maximum admin limit reached'])
                        ->withInput();
                }
                break;
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            Log::error('Validation failed', $validator->errors()->toArray());
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $userData = [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'gender' => $request->gender,
                'role' => $request->role,
                'password' => Hash::make($request->password),
            ];

            // Handle role-specific data
            switch ($role) {
                case 'teacher':
                    $userData = array_merge($userData, [
                        'qualification' => $request->qualification,
                        'nic_number' => $request->nic_number,
                        'address' => $request->address,
                        'nic_front' => $this->handleFileUpload($request->file('nic_front'), 'nics'),
                        'nic_back' => $this->handleFileUpload($request->file('nic_back'), 'nics'),
                    ]);
                    break;

                case 'organization':
                    $userData = array_merge($userData, [
                        'company_name' => $request->company_name,
                        'website' => $request->website,
                        'representative_role' => $request->representative_role,
                        'nic_number' => $request->nic_number,
                        'address' => $request->address,
                        'cnic_front' => $this->handleFileUpload($request->file('cnic_front'), 'cnics'),
                        'cnic_back' => $this->handleFileUpload($request->file('cnic_back'), 'cnics'),
                    ]);
                    break;
            }

            Log::info('Creating user with data:', $userData);
            User::create($userData);

            return redirect()->route('index')->with('success', 'Registration successful!');

        } catch (\Exception $e) {
            Log::error('Registration failed: ' . $e->getMessage());
            $this->cleanupFiles($userData ?? []);
            return redirect()->back()
                ->withErrors(['error' => 'Registration failed. Please try again.'])
                ->withInput();
        }
    }

    private function handleFileUpload($file, $folder)
    {
        $path = public_path("uploads/$folder");
        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move($path, $filename);
        return "uploads/$folder/$filename";
    }

    private function cleanupFiles($userData)
    {
        $files = ['nic_front', 'nic_back', 'cnic_front', 'cnic_back'];
        foreach ($files as $file) {
            if (!empty($userData[$file])) {
                $path = public_path($userData[$file]);
                if (file_exists($path)) {
                    unlink($path);
                }
            }
        }
    }
}
