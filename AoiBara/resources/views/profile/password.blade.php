@extends('layouts.public', ['title' => 'Đổi mật khẩu — AoiBara'])
@section('content')
<div class="page-wrap integrated-view">


    <div class="container">

        <h1>Thay đổi mật khẩu</h1>

        <div class="card">

            <form action="{{ route('profile.password.update') }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- Mật khẩu hiện tại --}}
                <div class="form-group">

                    <label for="current_password">

                        Mật khẩu hiện tại

                        <span class="required">*</span>

                    </label>

                    <div class="password-group">

                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="current_password">
                            Hiện
                        </button>

                    </div>

                    @error('current_password')
                        <div class="validation-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Mật khẩu mới --}}
                <div class="form-group">

                    <label for="password">

                        Mật khẩu mới

                        <span class="required">*</span>

                    </label>

                    <div class="password-group">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            minlength="5"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password">
                            Hiện
                        </button>

                    </div>

                    <div class="hint">
                        Mật khẩu phải có ít nhất 5 ký tự,
                        tối đa 72 byte và khác mật khẩu hiện tại.
                    </div>

                    @error('password')
                        <div class="validation-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Xác nhận mật khẩu mới --}}
                <div class="form-group">

                    <label for="password_confirmation">

                        Xác nhận mật khẩu mới

                        <span class="required">*</span>

                    </label>

                    <div class="password-group">

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            autocomplete="new-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password_confirmation">
                            Hiện
                        </button>

                    </div>

                    @error('password_confirmation')
                        <div class="validation-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                {{-- Các nút chức năng --}}
                <div class="actions">

                    <button type="submit" class="btn">
                        Đổi mật khẩu
                    </button>

                    <a href="{{ route('profile.show') }}"
                       class="btn btn-secondary">
                        Hủy
                    </a>

                </div>

            </form>

        </div>

    </div>

    <script>
        // Xử lý hiện và ẩn mật khẩu
        document.querySelectorAll('.toggle-password')
            .forEach(function (button) {

                button.addEventListener('click', function () {

                    // Lấy ID ô mật khẩu tương ứng
                    const targetId = this.dataset.target;

                    const input = document.getElementById(targetId);

                    // Chuyển đổi trạng thái hiển thị
                    if (input.type === 'password') {

                        input.type = 'text';

                        this.textContent = 'Ẩn';

                    } else {

                        input.type = 'password';

                        this.textContent = 'Hiện';
                    }
                });
            });
    </script>


</div>
@endsection
