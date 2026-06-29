@extends('layouts.app')

@section('content')
    <style>
        body, #app, main, .wrapper {
            background-color: #ffffff !important;
        }

        header .logout-btn,
        header a[href*="logout"],
        header button[type="submit"],
        .header-right,
        [style*="logout"] {
            display: none !important;
        }

        .custom-radio {
            appearance: none;
            -webkit-appearance: none;
            width: 14px;
            height: 14px;
            border: 1px solid #8b7f73;
            border-radius: 50%;
            background-color: #ffffff;
            cursor: pointer;
            position: relative;
            margin: 0;
        }
        .custom-radio:checked {
            background-color: #8b7f73;
            border-color: #8b7f73;
        }

        input::placeholder,
        textarea::placeholder {
            color: #bfaea0 !important;
            opacity: 1;
        }

        input, textarea, select {
            color: #8b7f73 !important;
        }


        select {
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='%238b7f73'><path d='M7 10l5 5 5-5z'/></svg>");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
            padding-right: 40px !important;
        }
    </style>

    <div class="contact-wrapper" style="max-width: 750px; margin: 40px auto; padding: 0 20px; box-sizing: border-box; background-color: #ffffff;">

        <h2 style="text-align: center; color: #8b7f73; font-size: 22px; font-weight: normal; margin-bottom: 50px; font-family: 'Times New Roman', serif;">
            Contact
        </h2>

        <form action="/confirm" method="POST">
            @csrf

            <table style="width: 100%; border-spacing: 0; border-collapse: separate; margin-bottom: 50px; box-sizing: border-box;">

                <tr>
                    <th style="width: 35%; background-color: #ffffff; color: #8b7f73; font-weight: normal; font-size: 15px; padding: 16px 0; text-align: left; vertical-align: middle;">
                        お名前 <span style="color: #ff8a8a; margin-left: 2px;">※</span>
                    </th>
                    <td style="width: 65%; background-color: #ffffff; padding: 16px 0; vertical-align: middle;">
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <div style="display: flex; gap: 20px; width: 100%;">

                                <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="例: 山田" style="flex: 1; padding: 12px 15px; border: none; background-color: #f6f5f4; box-sizing: border-box;">
                                <input type="text" name="first_name" value="{{ old('first_name') }}" placeholder="例: 太郎" style="flex: 1; padding: 12px 15px; border: none; background-color: #f6f5f4; box-sizing: border-box;">
                            </div>
                            @error('last_name') <span style="color: #ff4d4d; font-size: 12px;">・{{ $message }}</span> @enderror
                            @error('first_name') <span style="color: #ff4d4d; font-size: 12px;">・{{ $message }}</span> @enderror
                        </div>
                    </td>
                </tr>

                <tr>
                    <th style="background-color: #ffffff; color: #8b7f73; font-weight: normal; font-size: 15px; padding: 16px 0; text-align: left; vertical-align: middle;">
                        性別 <span style="color: #ff8a8a; margin-left: 2px;">※</span>
                    </th>
                    <td style="background-color: #ffffff; padding: 16px 0; vertical-align: middle;">
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <div style="display: flex; align-items: center; gap: 24px; color: #8b7f73; font-size: 14px;">
                                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                    <input type="radio" name="gender" value="1" {{ old('gender') == '1' ? 'checked' : '' }} class="custom-radio"> 男性
                                </label>
                                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                    <input type="radio" name="gender" value="2" {{ old('gender') == '2' ? 'checked' : '' }} class="custom-radio"> 女性
                                </label>
                                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                    <input type="radio" name="gender" value="3" {{ old('gender') == '3' ? 'checked' : '' }} class="custom-radio"> その他
                                </label>
                            </div>
                            @error('gender') <span style="color: #ff4d4d; font-size: 12px;">・{{ $message }}</span> @enderror
                        </div>
                    </td>
                </tr>

                <tr>
                    <th style="background-color: #ffffff; color: #8b7f73; font-weight: normal; font-size: 15px; padding: 16px 0; text-align: left; vertical-align: middle;">
                        メールアドレス <span style="color: #ff8a8a; margin-left: 2px;">※</span>
                    </th>
                    <td style="background-color: #ffffff; padding: 16px 0; vertical-align: middle;">
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <input type="text" name="email" value="{{ old('email') }}" placeholder="例: test@example.com" style="width: 100%; padding: 12px 15px; border: none; background-color: #f6f5f4; box-sizing: border-box;">
                            @error('email') <span style="color: #ff4d4d; font-size: 12px;">・{{ $message }}</span> @enderror
                        </div>
                    </td>
                </tr>

                <tr>
                    <th style="background-color: #ffffff; color: #8b7f73; font-weight: normal; font-size: 15px; padding: 16px 0; text-align: left; vertical-align: middle;">
                        電話番号 <span style="color: #ff8a8a; margin-left: 2px;">※</span>
                    </th>
                    <td style="background-color: #ffffff; padding: 16px 0; vertical-align: middle;">
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <div style="display: flex; align-items: center; gap: 15px; color: #8b7f73;">
                                <input type="tel" name="tel_1" value="{{ old('tel_1') }}" placeholder="080" style="flex: 1; padding: 12px 10px; text-align: center; border: none; background-color: #f6f5f4; box-sizing: border-box;">
                                <span>-</span> 
                                <input type="tel" name="tel_2" value="{{ old('tel_2') }}" placeholder="1234" style="flex: 1; padding: 12px 10px; text-align: center; border: none; background-color: #f6f5f4; box-sizing: border-box;">
                                <span>-</span> 
                                <input type="tel" name="tel_3" value="{{ old('tel_3') }}" placeholder="5678" style="flex: 1; padding: 12px 10px; text-align: center; border: none; background-color: #f6f5f4; box-sizing: border-box;">
                            </div>
                            @if($errors->has('tel_1') || $errors->has('tel_2') || $errors->has('tel_3'))
                                <span style="color: #ff4d4d; font-size: 12px;">
                                    ・{{ $errors->first('tel_1') ?: ($errors->first('tel_2') ?: $errors->first('tel_3')) }}
                                </span>
                            @endif
                        </div>
                    </td>
                </tr>

                <tr>
                    <th style="background-color: #ffffff; color: #8b7f73; font-weight: normal; font-size: 15px; padding: 16px 0; text-align: left; vertical-align: middle;">
                        住所 <span style="color: #ff8a8a; margin-left: 2px;">※</span>
                    </th>
                    <td style="background-color: #ffffff; padding: 16px 0; vertical-align: middle;">
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <input type="text" name="address" value="{{ old('address') }}" placeholder="例: 東京都渋谷区千駄ヶ谷1-2-3" style="width: 100%; padding: 12px 15px; border: none; background-color: #f6f5f4; box-sizing: border-box;">
                            @error('address') <span style="color: #ff4d4d; font-size: 12px;">・{{ $message }}</span> @enderror
                        </div>
                    </td>
                </tr>

                <tr>
                    <th style="background-color: #ffffff; color: #8b7f73; font-weight: normal; font-size: 15px; padding: 16px 0; text-align: left; vertical-align: middle;">
                        建物名
                    </th>
                    <td style="background-color: #ffffff; padding: 16px 0; vertical-align: middle;">
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <input type="text" name="building" value="{{ old('building') }}" placeholder="例: 千駄ヶ谷マンション101" style="width: 100%; padding: 12px 15px; border: none; background-color: #f6f5f4; box-sizing: border-box;">
                        </div>
                    </td>
                </tr>

                <tr>
                    <th style="background-color: #ffffff; color: #8b7f73; font-weight: normal; font-size: 15px; padding: 16px 0; text-align: left; vertical-align: middle; white-space: nowrap;">
                        お問い合わせの種類<span style="color: #ff8a8a; margin-left: 2px;">※</span>
                    </th>
                    <td style="background-color: #ffffff; padding: 16px 0; vertical-align: middle;">
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <select name="category_id" style="width: 100%; padding: 12px 15px; border: none; background-color: #f6f5f4; box-sizing: border-box; cursor: pointer;">
                                <option value="">選択してください</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->content }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span style="color: #ff4d4d; font-size: 12px;">・{{ $message }}</span> @enderror
                        </div>
                    </td>
                </tr>

                <tr>
                    <th style="background-color: #ffffff; color: #8b7f73; font-weight: normal; font-size: 15px; padding: 16px 0; text-align: left; vertical-align: top; pt: 20px;">
                        お問い合わせ内容 <span style="color: #ff8a8a; margin-left: 2px;">※</span>
                    </th>
                    <td style="background-color: #ffffff; padding: 16px 0; vertical-align: middle;">
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <textarea name="detail" placeholder="お問い合わせ内容をご記載ください" style="width: 100%; height: 140px; padding: 12px 15px; border: none; background-color: #f6f5f4; resize: vertical; box-sizing: border-box; font-family: sans-serif;">{{ old('detail') }}</textarea>
                            @error('detail') <span style="color: #ff4d4d; font-size: 12px;">・{{ $message }}</span> @enderror
                        </div>
                    </td>
                </tr>

            </table>

            <div style="display: flex; justify-content: center; align-items: center; margin-top: 20px;">
                <button type="submit" style="background-color: #7b6f63; color: #ffffff; border: none; padding: 14px 50px; font-size: 15px; cursor: pointer; border-radius: 0; font-family: sans-serif;">確認画面</button>
            </div>

        </form>
    </div>
@endsection