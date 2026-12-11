<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Homestay;
use App\Models\HomestayImage;
use App\Models\Tag;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\RoomImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class HomestayController extends Controller
{ public function index(Request $request)
    {
        $query = Homestay::with(['images', 'tags']);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('is_featured')) {
            $query->where('is_featured', $request->is_featured === '1');
        }

        $homestays = $query->latest()->paginate(20)->appends($request->all());

        $cities = Homestay::select('city')->distinct()->orderBy('city')->pluck('city');

        return view('admin.homestays.index', compact('homestays', 'cities'));
    }

    public function create()
    {
        $tags = Tag::all();
        return view('admin.homestays.create', compact('tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'district' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'total_rooms' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
            'is_featured' => 'nullable|boolean',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        DB::beginTransaction();
        try {
            $homestay = Homestay::create([
                'name' => $request->name,
                'description' => $request->description,
                'address' => $request->address,
                'city' => $request->city,
                'district' => $request->district,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'total_rooms' => $request->total_rooms,
                'status' => $request->status,
                'is_featured' => $request->has('is_featured'),
            ]);

            if ($request->has('tags')) {
                $homestay->tags()->attach($request->tags);
            }

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('homestays', 'public');
                    HomestayImage::create([
                        'homestay_id' => $homestay->id,
                        'image_url' => $path,
                        'is_primary' => $index === 0
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.homestays.index')
                ->with('success', 'Thêm homestay thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $homestay = Homestay::with(['images', 'tags', 'rooms.roomType', 'reviews'])
            ->findOrFail($id);

        return view('admin.homestays.show', compact('homestay'));
    }

    public function edit($id)
    {
        $homestay = Homestay::with(['images', 'tags', 'rooms.roomType'])->findOrFail($id);
        $tags = Tag::all();
        $roomTypes = RoomType::all(); 
        
        return view('admin.homestays.edit', compact('homestay', 'tags', 'roomTypes'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'district' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'total_rooms' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
            'is_featured' => 'nullable|boolean',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'delete_images' => 'nullable|array',
            'delete_images.*' => 'exists:homestay_images,id'
        ]);

        $homestay = Homestay::findOrFail($id);

        DB::beginTransaction();
        try {
            $currentRoomCount = $homestay->rooms()->sum('quantity');
            if ($request->total_rooms < $currentRoomCount) {
                return back()->withErrors([
                    'total_rooms' => "Không thể giảm tổng số phòng xuống dưới {$currentRoomCount} (đã có {$currentRoomCount} phòng)"
                ])->withInput();
            }

            $homestay->update([
                'name' => $request->name,
                'description' => $request->description,
                'address' => $request->address,
                'city' => $request->city,
                'district' => $request->district,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'total_rooms' => $request->total_rooms,
                'status' => $request->status,
                'is_featured' => $request->has('is_featured'),
            ]);

            if ($request->has('tags')) {
                $homestay->tags()->sync($request->tags);
            } else {
                $homestay->tags()->detach();
            }

            if ($request->has('delete_images')) {
                foreach ($request->delete_images as $imageId) {
                    $image = HomestayImage::find($imageId);
                    if ($image) {
                        Storage::disk('public')->delete($image->image_url);
                        $image->delete();
                    }
                }
            }

            if ($request->hasFile('images')) {
                $isPrimary = $homestay->images()->count() === 0;
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('homestays', 'public');
                    HomestayImage::create([
                        'homestay_id' => $homestay->id,
                        'image_url' => $path,
                        'is_primary' => $isPrimary && $index === 0
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('admin.homestays.index')
                ->with('success', 'Cập nhật homestay thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $homestay = Homestay::findOrFail($id);

        DB::beginTransaction();
        try {
            foreach ($homestay->images as $image) {
                Storage::disk('public')->delete($image->image_url);
            }

            $homestay->delete();

            DB::commit();

            return redirect()->route('admin.homestays.index')
                ->with('success', 'Xóa homestay thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    // ============================================
    // ROOM MANAGEMENT METHODS
    // ============================================

    public function rooms($homestayId)
    {
        $homestay = Homestay::with('rooms.roomType')->findOrFail($homestayId);
        return view('admin.homestays.rooms.index', compact('homestay'));
    }

    public function createRoom($homestayId)
    {
        $homestay = Homestay::findOrFail($homestayId);
        $roomTypes = RoomType::all();
        
        $currentRoomCount = $homestay->rooms()->sum('quantity');
        $availableSlots = $homestay->total_rooms - $currentRoomCount;
        
        return view('admin.homestays.rooms.create', compact('homestay', 'roomTypes', 'availableSlots'));
    }

    public function storeRoom(Request $request, $homestayId)
    {
        $homestay = Homestay::findOrFail($homestayId);
        
        $currentRoomCount = $homestay->rooms()->sum('quantity');
        $availableSlots = $homestay->total_rooms - $currentRoomCount;
        
        $validated = $request->validate([
            'room_name' => 'required|string|max:255',
            'room_type_id' => 'required|exists:room_types,id',
            'quantity' => [
                'required',
                'integer',
                'min:1',
                "max:{$availableSlots}" 
            ],
            'price_per_night' => 'required|numeric|min:0',
            'vip_price' => 'nullable|numeric|min:0',
            'room_size' => 'nullable|numeric|min:0',
            'max_guests' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'amenities' => 'nullable|string',
            'status' => 'required|in:available,occupied,maintenance,unavailable',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ], [
            'room_name.required' => 'Tên phòng không được để trống',
            'room_type_id.required' => 'Vui lòng chọn loại phòng',
            'quantity.max' => "Chỉ còn thể thêm tối đa {$availableSlots} phòng (Homestay có {$homestay->total_rooms} phòng, đã thêm {$currentRoomCount} phòng)",
            'price_per_night.required' => 'Giá ngày thường không được để trống',
            'max_guests.required' => 'Số khách tối đa không được để trống',
        ]);

        DB::beginTransaction();
        try {
            if ($currentRoomCount + $validated['quantity'] > $homestay->total_rooms) {
                return back()->withErrors([
                    'quantity' => "Không thể thêm {$validated['quantity']} phòng. Chỉ còn {$availableSlots} slot trống."
                ])->withInput();
            }

            $room = Room::create([
                'homestay_id' => $homestayId,
                'room_type_id' => $validated['room_type_id'],
                'room_name' => $validated['room_name'],
                'quantity' => $validated['quantity'],
                'price_per_night' => $validated['price_per_night'],
                'vip_price' => $validated['vip_price'],
                'room_size' => $validated['room_size'],
                'max_guests' => $validated['max_guests'],
                'description' => $validated['description'],
                'amenities' => $validated['amenities'],
                'status' => $validated['status'],
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('rooms', 'public');
                    
                    RoomImage::create([
                        'room_id' => $room->id,
                        'image_url' => $path,
                        'is_primary' => $index === 0
                    ]);
                }
            }

            DB::commit();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Thêm phòng thành công!',
                    'room' => $room,
                    'available_slots' => $homestay->total_rooms - ($currentRoomCount + $validated['quantity'])
                ]);
            }

            return redirect()->route('admin.homestays.show', $homestayId)
                ->with('success', 'Thêm phòng thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function editRoom($homestayId, $roomId)
    {
        $homestay = Homestay::findOrFail($homestayId);
        $room = Room::where('homestay_id', $homestayId)->findOrFail($roomId);
        $roomTypes = RoomType::all();
        
        $currentRoomCount = $homestay->rooms()->where('id', '!=', $roomId)->sum('quantity');
        $maxQuantity = $homestay->total_rooms - $currentRoomCount;
        
        return view('admin.homestays.rooms.edit', compact('homestay', 'room', 'roomTypes', 'maxQuantity'));
    }

    public function updateRoom(Request $request, $homestayId, $roomId)
    {
        $homestay = Homestay::findOrFail($homestayId);
        $room = Room::where('homestay_id', $homestayId)->findOrFail($roomId);
        
        $otherRoomsCount = $homestay->rooms()->where('id', '!=', $roomId)->sum('quantity');
        $maxQuantity = $homestay->total_rooms - $otherRoomsCount;

        $validated = $request->validate([
            'room_name' => 'required|string|max:255',
            'room_type_id' => 'required|exists:room_types,id',
            'quantity' => [
                'required',
                'integer',
                'min:1',
                "max:{$maxQuantity}"
            ],
            'price_per_night' => 'required|numeric|min:0',
            'vip_price' => 'nullable|numeric|min:0',
            'room_size' => 'nullable|numeric|min:0',
            'max_guests' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'amenities' => 'nullable|string',
            'status' => 'required|in:available,occupied,maintenance,unavailable',
        ], [
            'quantity.max' => "Số lượng tối đa cho phép là {$maxQuantity} phòng (Tổng: {$homestay->total_rooms}, Các phòng khác: {$otherRoomsCount})"
        ]);

        $room->update($validated);

        return redirect()->route('admin.homestays.show', $homestayId)
            ->with('success', 'Cập nhật phòng thành công!');
    }

    public function destroyRoom($homestayId, $roomId)
    {
        $room = Room::where('homestay_id', $homestayId)->findOrFail($roomId);
        
        if ($room->bookings()->whereIn('booking_status', ['pending', 'confirmed', 'checked_in'])->count() > 0) {
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể xóa phòng đã có booking đang hoạt động!'
                ], 422);
            }
            
            return back()->with('error', 'Không thể xóa phòng đã có booking đang hoạt động!');
        }
        
        DB::beginTransaction();
        try {
            foreach ($room->images as $image) {
                Storage::disk('public')->delete($image->image_url);
                $image->delete();
            }
            
            $room->delete();
            
            DB::commit();
            
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Xóa phòng thành công!'
                ]);
            }

            return redirect()->route('admin.homestays.show', $homestayId)
                ->with('success', 'Xóa phòng thành công!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
                ], 500);
            }
            
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    // ============================================
    // IMAGE MANAGEMENT
    // ============================================

    public function uploadImages(Request $request, $id)
    {
        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $homestay = Homestay::findOrFail($id);

        if ($request->hasFile('images')) {
            $isPrimary = $homestay->images()->count() === 0;
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('homestays', 'public');
                HomestayImage::create([
                    'homestay_id' => $homestay->id,
                    'image_url' => $path,
                    'is_primary' => $isPrimary && $index === 0
                ]);
            }
        }

        return back()->with('success', 'Upload ảnh thành công!');
    }

    public function deleteImage($imageId)
    {
        $image = HomestayImage::findOrFail($imageId);
        Storage::disk('public')->delete($image->image_url);
        $image->delete();

        return back()->with('success', 'Xóa ảnh thành công!');
    }
}