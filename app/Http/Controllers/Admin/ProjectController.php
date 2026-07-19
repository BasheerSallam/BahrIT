<?php

namespace App\Http\Controllers\Admin;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends BaseController
{
    use \App\Traits\Reorderable;

    protected function getModelClass(): string { return \App\Models\Project::class; }

    public function index(Request $request)
    {
        $query = Project::query();

        if ($search = $request->input('search')) {
            $locale = app()->getLocale();
            $query->where(function ($q) use ($search, $locale) {
                $q->whereRaw("JSON_EXTRACT(title, ?) LIKE ?", ['$.' . $locale, "%{$search}%"])
                  ->orWhereRaw("JSON_EXTRACT(client_name, ?) LIKE ?", ['$.' . $locale, "%{$search}%"]);
            });
        }

        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->boolean('status'));
        }

        $projects = $query->orderBy('sort_order')->paginate(15);
        return view('admin.cruds.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.cruds.projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'short_description_ar' => 'required|string',
            'short_description_en' => 'required|string',
            'full_description_ar' => 'nullable|string',
            'full_description_en' => 'nullable|string',
            'client_name_ar' => 'required|string|max:255',
            'client_name_en' => 'required|string|max:255',
            'project_date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'video_url' => 'nullable|string|max:500',
            'company_name_ar' => 'nullable|string|max:255',
            'company_name_en' => 'nullable|string|max:255',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'company_website' => 'nullable|string|max:500',
        ]);

        $project = Project::create([
            'title' => ['ar' => $data['title_ar'], 'en' => $data['title_en']],
            'short_description' => ['ar' => $data['short_description_ar'], 'en' => $data['short_description_en']],
            'full_description' => ['ar' => $data['full_description_ar'] ?? '', 'en' => $data['full_description_en'] ?? ''],
            'client_name' => ['ar' => $data['client_name_ar'], 'en' => $data['client_name_en']],
            'project_date' => $data['project_date'] ?? null,
            'video_url' => $data['video_url'] ?? null,
            'company_name' => ['ar' => $data['company_name_ar'] ?? '', 'en' => $data['company_name_en'] ?? ''],
            'company_website' => $data['company_website'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->hasFile('cover_image')) {
            $path = upload_optimized_image($request->file('cover_image'), 'projects/covers');
            $project->update(['cover_image' => $path]);
        }

        if ($request->hasFile('company_logo')) {
            $path = upload_optimized_image($request->file('company_logo'), 'projects/companies');
            $project->update(['company_logo' => $path]);
        }

        clear_frontend_cache();
        $this->logCreate($project);

        return redirect()->route('admin.projects.index')->with('success', __('messages.item_created'));
    }

    public function edit(Project $project)
    {
        return view('admin.cruds.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'short_description_ar' => 'required|string',
            'short_description_en' => 'required|string',
            'full_description_ar' => 'nullable|string',
            'full_description_en' => 'nullable|string',
            'client_name_ar' => 'required|string|max:255',
            'client_name_en' => 'required|string|max:255',
            'project_date' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'video_url' => 'nullable|string|max:500',
            'company_name_ar' => 'nullable|string|max:255',
            'company_name_en' => 'nullable|string|max:255',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'company_website' => 'nullable|string|max:500',
        ]);

        $old = $project->toArray();
        $project->update([
            'title' => ['ar' => $data['title_ar'], 'en' => $data['title_en']],
            'short_description' => ['ar' => $data['short_description_ar'], 'en' => $data['short_description_en']],
            'full_description' => ['ar' => $data['full_description_ar'] ?? '', 'en' => $data['full_description_en'] ?? ''],
            'client_name' => ['ar' => $data['client_name_ar'], 'en' => $data['client_name_en']],
            'project_date' => $data['project_date'] ?? null,
            'video_url' => $data['video_url'] ?? null,
            'company_name' => ['ar' => $data['company_name_ar'] ?? '', 'en' => $data['company_name_en'] ?? ''],
            'company_website' => $data['company_website'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', $project->is_active),
        ]);

        if ($request->hasFile('cover_image')) {
            if ($project->cover_image) {
                Storage::disk('public')->delete($project->cover_image);
            }
            $path = upload_optimized_image($request->file('cover_image'), 'projects/covers');
            $project->update(['cover_image' => $path]);
        }

        if ($request->hasFile('company_logo')) {
            if ($project->company_logo) {
                Storage::disk('public')->delete($project->company_logo);
            }
            $path = upload_optimized_image($request->file('company_logo'), 'projects/companies');
            $project->update(['company_logo' => $path]);
        }

        clear_frontend_cache();
        $this->logUpdate($project, $old);

        return redirect()->route('admin.projects.index')->with('success', __('messages.item_updated'));
    }

    public function destroy(Project $project)
    {
        if ($project->cover_image) {
            Storage::disk('public')->delete($project->cover_image);
        }
        if ($project->gallery) {
            foreach ($project->gallery as $image) {
                Storage::disk('public')->delete($image);
            }
        }
        if ($project->pdfs) {
            foreach ($project->pdfs as $pdf) {
                Storage::disk('public')->delete($pdf['path']);
            }
        }
        $project->delete();
        clear_frontend_cache();
        $this->logDelete($project);
        return redirect()->route('admin.projects.index')->with('success', __('messages.item_deleted'));
    }

    public function uploadPdf(Request $request, Project $project)
    {
        $request->validate([
            'pdf' => 'required|mimes:pdf|max:10240',
        ]);

        $path = $request->file('pdf')->store('projects/pdfs', 'public');
        $pdfs = $project->pdfs ?? [];
        $pdfs[] = [
            'name' => $request->file('pdf')->getClientOriginalName(),
            'path' => $path,
            'size' => $request->file('pdf')->getSize(),
        ];
        $project->update(['pdfs' => $pdfs]);

        $this->logCustom('upload_pdf', "Uploaded PDF to Project #{$project->id}");
        return redirect()->route('admin.projects.edit', $project)->with('success', __('messages.item_updated'));
    }

    public function deletePdf(Project $project, $index)
    {
        $pdfs = $project->pdfs ?? [];
        if (isset($pdfs[$index])) {
            Storage::disk('public')->delete($pdfs[$index]['path']);
            unset($pdfs[$index]);
            $project->update(['pdfs' => array_values($pdfs)]);
        }
        $this->logCustom('delete_pdf', "Deleted PDF from Project #{$project->id}");
        return redirect()->route('admin.projects.edit', $project)->with('success', __('messages.item_updated'));
    }

    public function uploadGallery(Request $request, Project $project)
    {
        $request->validate([
            'gallery_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $path = upload_optimized_image($request->file('gallery_image'), 'projects/gallery');
        $gallery = $project->gallery ?? [];
        $gallery[] = $path;
        $project->update(['gallery' => $gallery]);

        $this->logCustom('upload_gallery', "Uploaded image to Project #{$project->id}");
        return redirect()->route('admin.projects.edit', $project)->with('success', __('messages.item_updated'));
    }

    public function deleteGallery(Project $project, $index)
    {
        $gallery = $project->gallery ?? [];
        if (isset($gallery[$index])) {
            Storage::disk('public')->delete($gallery[$index]);
            unset($gallery[$index]);
            $project->update(['gallery' => array_values($gallery)]);
        }
        $this->logCustom('delete_gallery', "Deleted image from Project #{$project->id}");
        return redirect()->route('admin.projects.edit', $project)->with('success', __('messages.item_updated'));
    }

    public function uploadDocument(Request $request, Project $project)
    {
        $request->validate([
            'document' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt|max:20480',
        ]);

        $path = $request->file('document')->store('projects/documents', 'public');
        $docs = $project->documents ?? [];
        $docs[] = [
            'name' => $request->file('document')->getClientOriginalName(),
            'path' => $path,
            'size' => $request->file('document')->getSize(),
        ];
        $project->update(['documents' => $docs]);

        $this->logCustom('upload_document', "Uploaded document to Project #{$project->id}");
        return redirect()->route('admin.projects.edit', $project)->with('success', __('messages.item_updated'));
    }

    public function deleteDocument(Project $project, $index)
    {
        $docs = $project->documents ?? [];
        if (isset($docs[$index])) {
            Storage::disk('public')->delete($docs[$index]['path']);
            unset($docs[$index]);
            $project->update(['documents' => array_values($docs)]);
        }
        $this->logCustom('delete_document', "Deleted document from Project #{$project->id}");
        return redirect()->route('admin.projects.edit', $project)->with('success', __('messages.item_updated'));
    }
}
