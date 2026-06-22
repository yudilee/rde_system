<?php

namespace App\Http\Controllers;

use App\Models\TimelineEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TimelineController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'timelineable_type' => 'required|string',
            'timelineable_id' => 'required|integer',
            'type' => 'required|in:comment,note,system_log,attachment',
            'content' => 'nullable|string',
            'attachment' => 'nullable|file|max:10240',
        ]);

        $data = [
            'timelineable_type' => $validated['timelineable_type'],
            'timelineable_id' => $validated['timelineable_id'],
            'user_id' => auth()->id(),
            'type' => $validated['type'],
            'content' => $validated['content'] ?? '',
        ];

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('timeline-attachments');
            $data['file_path'] = $path;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_mime'] = $file->getMimeType();
            $data['file_size'] = $file->getSize();
            $data['type'] = 'attachment';
        }

        TimelineEntry::create($data);

        return back()->with('success', 'Entry added.');
    }

    public function destroy(TimelineEntry $timelineEntry)
    {
        if ($timelineEntry->file_path) {
            Storage::delete($timelineEntry->file_path);
        }
        $timelineEntry->delete();
        return back()->with('success', 'Entry deleted.');
    }

    public function download(TimelineEntry $timelineEntry)
    {
        if (!$timelineEntry->file_path || !Storage::exists($timelineEntry->file_path)) {
            abort(404, 'File not found or has been deleted.');
        }
        return Storage::download($timelineEntry->file_path, $timelineEntry->file_name);
    }
}
