<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProfileController extends Controller
{
    // Hiển thị thông tin cá nhân
    public function show(Request $request): View
    {
        // Lấy tài khoản đang đăng nhập
        $user = $request->user();

        // Trả dữ liệu về giao diện thông tin cá nhân
        return view('profile.show', compact('user'));
    }


    // Hiển thị biểu mẫu chỉnh sửa thông tin cá nhân
    public function edit(Request $request): View
    {
        // Lấy tài khoản đang đăng nhập
        $user = $request->user();

        // Trả dữ liệu về giao diện chỉnh sửa
        return view('profile.edit', compact('user'));
    }


    // Cập nhật thông tin cá nhân
    public function update(Request $request): RedirectResponse
    {
        // Lấy tài khoản đang đăng nhập
        $user = $request->user();

        // Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],
        ], [
            'name.required' => 'Vui lòng nhập tên người dùng.',
            'name.string' => 'Tên người dùng không hợp lệ.',
            'name.max' => 'Tên người dùng không được vượt quá 100 ký tự.',

            'avatar.image' => 'Tệp tải lên phải là hình ảnh.',
            'avatar.mimes' => 'Ảnh đại diện chỉ hỗ trợ JPG, JPEG, PNG và WEBP.',
            'avatar.max' => 'Dung lượng ảnh không được vượt quá 4 MB.',
            'avatar.uploaded' => 'Không thể tải ảnh lên. Vui lòng kiểm tra dung lượng ảnh.',
        ]);

        // Lưu lại đường dẫn ảnh đại diện cũ
        $oldAvatar = $user->avatar;

        // Đường dẫn ảnh đại diện mới
        $newAvatar = null;

        try {

            // Kiểm tra người dùng có tải ảnh mới lên hay không
            if ($request->hasFile('avatar')) {

                // Lưu ảnh vào storage/app/public/avatars
                $newAvatar = $request->file('avatar')
                    ->store('avatars', 'public');

                // Kiểm tra kết quả lưu ảnh
                if (!$newAvatar) {
                    return back()
                        ->withInput()
                        ->with('error', 'Không thể lưu ảnh đại diện.');
                }

                // Cập nhật đường dẫn ảnh mới
                $user->avatar = $newAvatar;
            }

            // Cập nhật tên người dùng
            $user->name = $validated['name'];

            // Lưu thông tin vào cơ sở dữ liệu
            $user->saveOrFail();

        } catch (Throwable $e) {

            // Cập nhật thất bại thì dọn ảnh mới vừa tải lên
            if ($newAvatar) {
                Storage::disk('public')->delete($newAvatar);
            }

            // Ghi nhận lỗi vào log Laravel
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Cập nhật thông tin thất bại. Vui lòng thử lại.');
        }

        // Chỉ dọn ảnh cũ sau khi cập nhật CSDL thành công
        if (
            $newAvatar
            && $oldAvatar
            && $oldAvatar !== $newAvatar
            && preg_match('#^avatars/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$#i', $oldAvatar)
        ) {
            try {
                if (!Storage::disk('public')->delete($oldAvatar)) {
                    logger()->warning('Không thể xóa ảnh đại diện cũ.', [
                        'user_id' => $user->id,
                    ]);
                }
            } catch (Throwable $e) {
                report($e);
            }
        }

        // Quay lại trang thông tin cá nhân
        return redirect()
            ->route('profile.show')
            ->with('success', 'Cập nhật thông tin cá nhân thành công!');
    }


    // Hiển thị biểu mẫu thay đổi mật khẩu
    public function editPassword(): View
    {
        return view('profile.password');
    }


    // Xử lý thay đổi mật khẩu
    public function updatePassword(Request $request): RedirectResponse
    {
        // Lấy tài khoản đang đăng nhập
        $user = $request->user();

        // Kiểm tra dữ liệu đầu vào
        $validated = $request->validate([

            // Mật khẩu hiện tại
            'current_password' => [
                'bail',
                'required',
                'string',
                'current_password',
            ],

            // Mật khẩu mới
            'password' => [
                'bail',
                'required',
                'string',
                'min:5',
                'different:current_password',
                'confirmed',
                function ($attribute, $value, $fail) {
                    if (strlen($value) > 72) {
                        $fail('Mật khẩu không được vượt quá 72 byte.');
                    }
                },
            ],

            // Xác nhận mật khẩu mới
            'password_confirmation' => [
                'required',
                'string',
            ],

        ], [

            'current_password.required' =>
                'Vui lòng nhập mật khẩu hiện tại.',

            'current_password.string' =>
                'Mật khẩu hiện tại không hợp lệ.',

            'current_password.current_password' =>
                'Mật khẩu hiện tại không chính xác.',

            'password.required' =>
                'Vui lòng nhập mật khẩu mới.',

            'password.string' =>
                'Mật khẩu mới không hợp lệ.',

            'password.min' =>
                'Mật khẩu mới phải có ít nhất 5 ký tự.',

            'password.different' =>
                'Mật khẩu mới phải khác mật khẩu hiện tại.',

            'password.confirmed' =>
                'Xác nhận mật khẩu mới không khớp.',

            'password_confirmation.required' =>
                'Vui lòng xác nhận mật khẩu mới.',

            'password_confirmation.string' =>
                'Xác nhận mật khẩu không hợp lệ.',

        ]);

        // Cập nhật mật khẩu mới
        // Model User đã khai báo hashed cast
        $user->password = $validated['password'];

        // Lưu mật khẩu vào cơ sở dữ liệu
        $user->saveOrFail();

        // Tạo lại ID phiên đăng nhập hiện tại
        $request->session()->regenerate(true);

        // Quay lại trang thông tin cá nhân
        return redirect()
            ->route('profile.show')
            ->with('success', 'Thay đổi mật khẩu thành công!');
    }
}
