<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\Withdrawal;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    /**
     * Calculate teacher's available balance
     */
   public function calculateBalance()
    {
        return Payment::where('teacher_id', Auth::id())
                ->sum('teacher_earning') 
            - Withdrawal::where('teacher_id', Auth::id())
                ->where('status', '!=', 'rejected')
                ->sum('amount');
    }

    // Dashboard
  public function dashboard()
{
    $teacher = Auth::user();
    
    return view('teacher.dashboard', [
        'teacher' => $teacher,
        'courses' => Course::where('teacher_id', $teacher->id)
            ->withCount('enrollments')
            ->latest()
            ->get(),
        'monthlyEarnings' => Payment::where('teacher_id', $teacher->id)
            ->selectRaw('SUM(teacher_earning) as total, DATE_FORMAT(created_at, "%Y-%m") as month')
            ->groupBy('month')
            ->orderBy('month')
            ->get(),
        'balance' => $this->calculateBalance(),
        'totalEarnings' => Payment::where('teacher_id', $teacher->id)
            ->sum('teacher_earning'),
        'pendingWithdrawals' => Withdrawal::where('teacher_id', $teacher->id)
            ->where('status', 'pending')
            ->sum('amount')
    ]);
}

    /**
     * Show and Update Profile
     */
    public function profile()
    {
        return view('teacher.profile');
    }

    public function updateProfile(Request $request)
    {
        $teacher = Auth::user();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($teacher->id)
            ],
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($teacher->avatar) {
                Storage::disk('public')->delete($teacher->avatar);
            }
            $validated['avatar'] = $request->file('avatar')
                ->store('uploads/profiles', 'public');
        }

        $teacher->update($validated);

        return redirect()->route('teacher.profile')
            ->with('success', 'Profile updated successfully.')
            ->with('balance', $this->calculateBalance());
    }

    /**
     * Remove Profile Picture
     */
    public function removeAvatar()
    {
        $teacher = Auth::user();
        if ($teacher->avatar) {
            Storage::disk('public')->delete($teacher->avatar);
            $teacher->avatar = null;
            $teacher->save();
        }

        return redirect()->route('teacher.profile')
            ->with('success', 'Profile picture removed.')
            ->with('balance', $this->calculateBalance());
    }

    /**
     * Show & Manage Courses
     */
   public function myCourses()
{
    return view('teacher.my_courses', [
        'courses' => Course::where('teacher_id', Auth::id())
            ->withCount(['enrollments', 'payments'])
            ->latest()
            ->get()
    ]);
}

    public function createCourse()
    {
        return view('teacher.create_course');
    }

   public function storeCourse(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255|unique:courses,title',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'thumbnail' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        'videos.*' => 'required|file|mimetypes:video/mp4,video/webm,video/ogg|max:102400'
    ]);

    try {
        $course = new Course();
        $course->teacher_id = Auth::id();
        $course->title = $validated['title'];
        $course->description = $validated['description'];
        $course->price = $validated['price'];
        $course->status = 'pending';
        
        // Store thumbnail
        $course->thumbnail = $request->file('thumbnail')->store('uploads/thumbnails', 'public');

        // Store videos
        $videoPaths = [];
        foreach ($request->file('videos') as $video) {
            $videoPaths[] = $video->store('uploads/videos', 'public');
        }
        $course->videos = json_encode($videoPaths);
        
        $course->save();

        return redirect()->route('teacher.my_courses')
            ->with('success', 'Course created successfully! Waiting for admin approval.');
            
    } catch (\Exception $e) {
        return back()->withInput()
            ->with('error', 'Failed to create course: ' . $e->getMessage());
    }
}
    public function editCourse($id)
    {
        return view('teacher.edit_course', [
            'course' => Course::where('teacher_id', Auth::id())->findOrFail($id),
            'balance' => $this->calculateBalance()
        ]);
    }

    public function updateCourse(Request $request, $id)
    {
        $course = Course::where('teacher_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('courses')->ignore($course->id)
            ],
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        try {
            if ($request->hasFile('thumbnail')) {
                if ($course->thumbnail) {
                    Storage::disk('public')->delete($course->thumbnail);
                }
                $validated['thumbnail'] = $request->file('thumbnail')
                    ->store('uploads/thumbnails', 'public');
            }

            $course->update($validated);

            return redirect()->route('teacher.my_courses')
                ->with('success', 'Course updated successfully!')
                ->with('balance', $this->calculateBalance());
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Failed to update course: ' . $e->getMessage());
        }
    }

    public function deleteCourse($id)
    {
        $course = Course::where('teacher_id', Auth::id())->findOrFail($id);

        try {
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            if ($course->videos) {
                foreach (json_decode($course->videos) as $video) {
                    Storage::disk('public')->delete($video);
                }
            }
            $course->delete();

            return redirect()->route('teacher.my_courses')
                ->with('success', 'Course deleted successfully!')
                ->with('balance', $this->calculateBalance());
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete course: ' . $e->getMessage());
        }
    }

    /**
     * Manage Earnings & Withdrawals
     */
 public function earnings()
{
    $teacher = Auth::user();
    
    return view('teacher.earnings', [
        'totalEarnings' => Payment::where('teacher_id', $teacher->id)
            ->sum('teacher_earning'),
        'courses' => Course::where('teacher_id', $teacher->id)
            ->withCount('enrollments')
            ->withSum('payments as earnings', 'teacher_earning')
            ->latest()
            ->get(),
        'monthlyEarnings' => Payment::where('teacher_id', $teacher->id)
            ->selectRaw('SUM(teacher_earning) as total, DATE_FORMAT(created_at, "%Y-%m") as month')
            ->groupBy('month')
            ->orderBy('month')
            ->get(),
        'recentWithdrawals' => Withdrawal::where('teacher_id', $teacher->id)
            ->latest()
            ->take(5)
            ->get()
    ]);
}
    public function withdrawals()
{
    return view('teacher.withdrawals', [
        'withdrawals' => Withdrawal::where('teacher_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10),
        'balance' => $this->calculateBalance() 
    ]);
}

    public function requestWithdrawal(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:10',
            'account_details' => 'required|string|min:10',
        ]);

        $teacher = Auth::user();
        $availableBalance = $this->calculateBalance();

        if ($validated['amount'] > $availableBalance) {
            return back()->withInput()
                ->with('error', 'Insufficient balance for withdrawal.');
        }

        try {
            Withdrawal::create([
                'teacher_id' => $teacher->id,
                'amount' => $validated['amount'],
                'account_details' => $validated['account_details'],
                'status' => 'pending',
            ]);

            return redirect()->route('teacher.withdrawals')
                ->with('success', 'Withdrawal request submitted successfully!')
                ->with('balance', $this->calculateBalance());
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Failed to submit withdrawal: ' . $e->getMessage());
        }
    }


    public function calculateEarnings($coursePrice)
{
    $commissionRate = 0.3; // 30% commission
    return [
        'teacher' => $coursePrice * (1 - $commissionRate),
        'admin' => $coursePrice * $commissionRate
    ];
}
// In TeacherController
public function percentageOfTotal($amount, $total)
{
    if ($total <= 0) return 0;
    return ($amount / $total) * 100;
}
    /**
     * Teacher Chat Page
     */
    public function chat()
    {
        return view('teacher.chat', [
            'balance' => $this->calculateBalance()
        ]);
    }
}