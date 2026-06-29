@extends('layouts.app')

@section('content')
    <style>
    html,
    body,
    #app,
    main,
    .wrapper,
    .confirm-wrapper {
        background-color: #ffffff !important;
        min-height: 100vh;
        margin: 0;
        padding: 0;
        }
    header .logout-btn,
    header a[href*="logout"],
    header button[type="submit"],
    .header-right,
    [style*="logout"] {
        display: none !important;
    }
    </style>

        <div class="contact-wrapper" style="max-width: 650px; margin: 60px auto; padding: 0 20px; box-sizing: border-box;">

            <h2
                style="text-align: center; color: #8b7f73; font-size: 26px; font-weight: normal; margin-bottom: 50px; font-family: 'Times New Roman', serif;">
                Confirm
            </h2>

            <form action="/store" method="POST">
                @csrf

                <table
                    style="width: 100%; border-spacing: 0; border-collapse: separate; border-top: 1px solid #e0dad4; border-left: 1px solid #e0dad4; margin-bottom: 50px; box-sizing: border-box;">

                    <tr>
                        <th
                            style="width: 30%; background-color: #bfb2a7; color: #ffffff; font-weight: normal; font-size: 14px; padding: 18px 20px; text-align: left; vertical-align: middle; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">
                            お名前
                        </th>
                        <td
                            style="width: 70%; background-color: #ffffff; color: #8b7f73; font-size: 14px; padding: 18px 20px; vertical-align: middle; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">
                            {{ $inputs['last_name'] ?? '' }} {{ $inputs['first_name'] ?? '' }}
                            <input type="hidden" name="last_name" value="{{ $inputs['last_name'] ?? '' }}">
                            <input type="hidden" name="first_name" value="{{ $inputs['first_name'] ?? '' }}">
                        </td>
                    </tr>

                    <tr>
                        <th
                            style="background-color: #bfb2a7; color: #ffffff; font-weight: normal; font-size: 14px; padding: 18px 20px; text-align: left; vertical-align: middle; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">
                            性別
                        </th>
                        <td
                            style="background-color: #ffffff; color: #8b7f73; font-size: 14px; padding: 18px 20px; vertical-align: middle; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">
                            @if(($inputs['gender'] ?? '') == '1') 男性 @elseif(($inputs['gender'] ?? '') == '2') 女性 @else その他 @endif
                            <input type="hidden" name="gender" value="{{ $inputs['gender'] ?? '' }}">
                        </td>
                    </tr>

                    <tr>
                        <th
                            style="background-color: #bfb2a7; color: #ffffff; font-weight: normal; font-size: 14px; padding: 18px 20px; text-align: left; vertical-align: middle; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">
                            メールアドレス
                        </th>
                        <td
                            style="background-color: #ffffff; color: #8b7f73; font-size: 14px; padding: 18px 20px; vertical-align: middle; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">
                            {{ $inputs['email'] ?? '' }}
                            <input type="hidden" name="email" value="{{ $inputs['email'] ?? '' }}">
                        </td>
                    </tr>

                    <tr>
                        <th
                            style="background-color: #bfb2a7; color: #ffffff; font-weight: normal; font-size: 14px; padding: 18px 20px; text-align: left; vertical-align: middle; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">
                            電話番号
                        </th>
                        <td
                            style="background-color: #ffffff; color: #8b7f73; font-size: 14px; padding: 18px 20px; vertical-align: middle; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">

                            {{ $inputs['tel_1'] ?? '' }}-{{ $inputs['tel_2'] ?? '' }}-{{ $inputs['tel_3'] ?? '' }}
                            
                            <input type="hidden" name="tel_1" value="{{ $inputs['tel_1'] ?? '' }}">
                            <input type="hidden" name="tel_2" value="{{ $inputs['tel_2'] ?? '' }}">
                            <input type="hidden" name="tel_3" value="{{ $inputs['tel_3'] ?? '' }}">
                        </td>
                    </tr>

                    <tr>
                        <th
                            style="background-color: #bfb2a7; color: #ffffff; font-weight: normal; font-size: 14px; padding: 18px 20px; text-align: left; vertical-align: middle; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">
                            住所
                        </th>
                        <td
                            style="background-color: #ffffff; color: #8b7f73; font-size: 14px; padding: 18px 20px; vertical-align: middle; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">
                            {{ $inputs['address'] ?? '' }}
                            <input type="hidden" name="address" value="{{ $inputs['address'] ?? '' }}">
                        </td>
                    </tr>

                    <tr>
                        <th
                            style="background-color: #bfb2a7; color: #ffffff; font-weight: normal; font-size: 14px; padding: 18px 20px; text-align: left; vertical-align: middle; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">
                            建物名
                        </th>
                        <td
                            style="background-color: #ffffff; color: #8b7f73; font-size: 14px; padding: 18px 20px; vertical-align: middle; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">
                            {{ $inputs['building'] ?? '' }}
                            <input type="hidden" name="building" value="{{ $inputs['building'] ?? '' }}">
                        </td>
                    </tr>

                    <tr>
                        <th
                            style="background-color: #bfb2a7; color: #ffffff; font-weight: normal; font-size: 14px; padding: 18px 20px; text-align: left; vertical-align: middle; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">
                            お問い合わせの種類
                        </th>
                        <td
                            style="background-color: #ffffff; color: #8b7f73; font-size: 14px; padding: 18px 20px; vertical-align: middle; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">
                            {{ $category->content ?? '' }}
                            <input type="hidden" name="category_id" value="{{ $inputs['category_id'] ?? '' }}">
                        </td>
                    </tr>

                    <tr>
                        <th
                            style="background-color: #bfb2a7; color: #ffffff; font-weight: normal; font-size: 14px; padding: 18px 20px; text-align: left; vertical-align: top; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">
                            お問い合わせ内容
                        </th>
                        <td
                            style="background-color: #ffffff; color: #8b7f73; font-size: 14px; padding: 18px 20px; vertical-align: middle; line-height: 1.6; border-right: 1px solid #e0dad4; border-bottom: 1px solid #e0dad4;">
                            {!! nl2br(e($inputs['detail'] ?? '')) !!}
                            <input type="hidden" name="detail" value="{{ $inputs['detail'] ?? '' }}">
                        </td>
                    </tr>
                </table>

                <div style="display: flex; justify-content: center; align-items: center; gap: 40px; margin-top: 40px;">
                    <button type="submit" style="padding: 12px 60px;">送信</button>
                    <button type="submit" name="action" value="back"
                        style="background: none !important; color: #8b7f73 !important; border: none !important; font-size: 14px; cursor: pointer; text-decoration: underline; padding: 0;">
                        修正
                    </button>
                </div>

            </form>
        </div>
@endsection