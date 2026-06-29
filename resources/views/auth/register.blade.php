@extends('layouts.app')

@section('content')
    <div style="background-color: #f4efe9; min-height: 80vh; width: 100%; padding: 60px 0; box-sizing: border-box;">
        <div class="auth-wrapper" style="max-width: 550px; margin: 40px auto; padding: 0 20px; box-sizing: border-box;">

            <h2
                style="text-align: center; color: #8b7f73; font-size: 22px; font-weight: normal; margin-bottom: 30px; font-family: 'Times New Roman', serif;">
                Register
            </h2>

            <div class="auth-card" style="width: 100%; background-color: #ffffff; padding: 40px; box-sizing: border-box;">

                <form action="{{ route('register') }}" method="POST" style="font-family: sans-serif;">
                    @csrf

                    <style>
                        .custom-input::placeholder {
                            color: #ccc5bd !important;
                            opacity: 1;
                        }

                        .custom-input:focus {
                            outline: none !important;
                        }
                    </style>

                    <div style="margin-bottom: 25px;">
                        <label style="display: block; color: #8b7f73; font-size: 14px; margin-bottom: 8px;">お名前</label>
                        <!-- requiredを削除しました -->
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="例: 山田 太郎" class="custom-input"
                            style="width: 100%; background-color: #f7f5f2; border: none; padding: 12px 15px; font-size: 14px; color: #8b7f73; box-sizing: border-box;">
                        @error('name')
                            <span
                                style="color: #e3342f; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="margin-bottom: 25px;">
                        <label style="display: block; color: #8b7f73; font-size: 14px; margin-bottom: 8px;">メールアドレス</label>
                        <!-- type="email"から"text"へ変更、requiredを削除しました -->
                        <input type="text" name="email" value="{{ old('email') }}" placeholder="例: test@example.com"
                            class="custom-input"
                            style="width: 100%; background-color: #f7f5f2; border: none; padding: 12px 15px; font-size: 14px; color: #8b7f73; box-sizing: border-box;">
                        @error('email')
                            <span
                                style="color: #e3342f; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="margin-bottom: 25px;">
                        <label style="display: block; color: #8b7f73; font-size: 14px; margin-bottom: 8px;">パスワード</label>
                        <!-- requiredを削除しました -->
                        <input type="password" name="password" placeholder="例: coachtech1106" class="custom-input"
                            style="width: 100%; background-color: #f7f5f2; border: none; padding: 12px 15px; font-size: 14px; color: #8b7f73; box-sizing: border-box;">
                        @error('password')
                            <span
                                style="color: #e3342f; font-size: 12px; display: block; margin-top: 5px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="text-align: center;">
                        <button type="submit"
                            style="background-color: #7b6f63; color: #ffffff; border: none; padding: 10px 45px; font-size: 14px; letter-spacing: 2px; cursor: pointer;">
                            登録
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection