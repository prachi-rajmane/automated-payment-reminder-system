<?php

namespace App\Http\Controllers;

use App\Models\ReminderHistory;
use App\Models\ReminderSetting;
use App\Services\ReminderService;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    // Display reminder settings and history
    public function index()
    {
        $settings = ReminderSetting::all();

        $histories = ReminderHistory::with([
            'invoice.customer',
            'reminderSetting'
        ])->latest()->paginate(10);

        return view('reminders.index', compact('settings', 'histories'));
    }

    // Update reminder setting
    
public function update(Request $request, string $id)
{
    $setting = ReminderSetting::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'days_offset' => 'required|integer|min:0|max:365',
        'timing' => 'required|in:before,on,after',
    ]);

    $validated['is_enabled'] = $request->input('is_enabled') == '1';

    $setting->update($validated);

    return redirect()->route('reminders.index')
        ->with('success', 'Reminder setting updated successfully!');
}


    // Manually trigger eligible reminders
    public function trigger(ReminderService $reminderService)
    {
        $reminderService->sendDueReminders();

        return redirect()->route('reminders.index')
            ->with('success', 'Reminder process completed!');
    }
}