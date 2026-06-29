@extends('layouts.app')

@section('content')
    <style>
        html,
        body,
        #app,
        main,
        .wrapper {
            background-color: #ffffff !important;
        }

        .admin-input:focus,
        .admin-select:focus {
            outline: none !important;
        }

        .admin-input::placeholder {
            color: #ccc5bd;
        }

        .custom-pagination svg {
            width: 15px;
            height: 15px;
        }

        .custom-pagination nav div:first-child {
            display: none;
        }

        .custom-pagination span,
        .custom-pagination a {
            padding: 5px 10px;
            font-size: 12px;
            text-decoration: none;
            color: #8b7f73;
            background-color: #ffffff;
        }

        .custom-pagination .active span {
            background-color: #7b6f63 !important;
            color: #ffffff !important;
        }

        .modal-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-color: rgba(0, 0, 0, 0.4);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .modal-backdrop:target {
            display: flex;
        }
    </style>

    <div
        style="background-color: #ffffff; min-height: 90vh; width: 100%; padding: 40px 0; box-sizing: border-box; font-family: sans-serif;">
        <div style="max-width: 1200px; margin: 0 auto; padding: 0 40px;">

            <h2
                style="text-align: center; color: #8b7f73; font-size: 24px; font-weight: normal; margin-top: 0; margin-bottom: 30px; letter-spacing: 2px; font-family: 'Times New Roman', serif;">
                Admin
            </h2>

            <form action="{{ route('admin.search') }}" method="GET"
                style="display: flex; gap: 15px; align-items: center; justify-content: center; margin-bottom: 40px; flex-wrap: wrap;">
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="名前やメールアドレスを入力してください"
                    class="admin-input"
                    style="width: 280px; background-color: #f7f5f2; border: none; padding: 12px 15px; font-size: 13px; color: #8b7f73; box-sizing: border-box;">

                <select name="gender" class="admin-select"
                    style="width: 100px; background-color: #f7f5f2; border: none; padding: 12px 15px; font-size: 13px; color: #8b7f73; box-sizing: border-box; appearance: none; background-image: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'10\' height=\'10\' viewBox=\'0 0 10 10\'><path d=\'M0 3l5 5 5-5z\' fill=\'%238b7f73\'/></svg>'); background-repeat: no-repeat; background-position: right 12px center;">
                    <option value="">性別</option>
                    <option value="1" {{ request('gender') == '1' ? 'selected' : '' }}>男性</option>
                    <option value="2" {{ request('gender') == '2' ? 'selected' : '' }}>女性</option>
                    <option value="3" {{ request('gender') == '3' ? 'selected' : '' }}>その他</option>
                </select>

                <select name="category_id" class="admin-select"
                    style="width: 180px; background-color: #f7f5f2; border: none; padding: 12px 15px; font-size: 13px; color: #8b7f73; box-sizing: border-box; appearance: none; background-image: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'10\' height=\'10\' viewBox=\'0 0 10 10\'><path d=\'M0 3l5 5 5-5z\' fill=\'%238b7f73\'/></svg>'); background-repeat: no-repeat; background-position: right 12px center;">
                    <option value="">お問い合わせ種類</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->content }}
                        </option>
                    @endforeach
                </select>

                <input type="date" name="date" value="{{ request('date') }}" class="admin-input"
                    style="width: 150px; background-color: #f7f5f2; border: none; padding: 10px 15px; font-size: 13px; color: #8b7f73; box-sizing: border-box;">

                <button type="submit"
                    style="background-color: #7b6f63; color: #ffffff; border: none; padding: 12px 35px; font-size: 13px; letter-spacing: 1px; cursor: pointer;">検索</button>
                <a href="{{ route('admin.reset') }}"
                    style="background-color: #e0dad4; color: #8b7f73; border: none; padding: 12px 35px; font-size: 13px; letter-spacing: 1px; text-decoration: none; display: inline-block; box-sizing: border-box;">リセット</a>
            </form>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <a href="{{ route('admin.export', array_merge(request()->query(), ['export' => 'csv'])) }}"
                    style="background-color: #e0dad4; color: #8b7f73; border: none; padding: 8px 20px; font-size: 12px; text-decoration: none;">エクスポート</a>
                <div class="custom-pagination">
                    {{ $contacts->links() }}
                </div>
            </div>

            <table
                style="width: 100%; border-collapse: collapse; background-color: #ffffff; border: 1px solid #f4efe9; box-shadow: 0 4px 12px rgba(0,0,0,0.01); margin-bottom: 20px;">
                <thead>
                    <tr style="background-color: #bfb2a7; color: #ffffff;">
                        <th style="padding: 15px; font-size: 14px; font-weight: normal; text-align: left; width: 20%;">お名前
                        </th>
                        <th style="padding: 15px; font-size: 14px; font-weight: normal; text-align: left; width: 10%;">性別
                        </th>
                        <th style="padding: 15px; font-size: 14px; font-weight: normal; text-align: left; width: 30%;">
                            メールアドレス</th>
                        <th style="padding: 15px; font-size: 14px; font-weight: normal; text-align: left; width: 30%;">
                            お問い合わせの種類</th>
                        <th style="padding: 15px; font-size: 14px; font-weight: normal; text-align: center; width: 10%;">
                        </th>
                    </tr>
                </thead>
                <tbody style="color: #8b7f73;">
                    @forelse($contacts as $contact)
                        <tr style="border-bottom: 1px solid #f4efe9;">
                            <td style="padding: 18px 15px; font-size: 13px;">{{ $contact->last_name }}
                                {{ $contact->first_name }}</td>
                            <td style="padding: 18px 15px; font-size: 13px;">
                                @if($contact->gender == 1) 男性 @elseif($contact->gender == 2) 女性 @else その他 @endif
                            </td>
                            <td style="padding: 18px 15px; font-size: 13px;">{{ $contact->email }}</td>
                            <td style="padding: 18px 15px; font-size: 13px;">{{ $contact->category->content ?? 'なし' }}</td>
                            <td style="padding: 18px 15px; text-align: center;">
                                <a href="#modal-{{ $contact->id }}"
                                    style="border: 1px solid #bfb2a7; background: none; color: #bfb2a7; padding: 5px 15px; font-size: 12px; text-decoration: none; cursor: pointer; display: inline-block;">
                                    詳細
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 40px; text-align: center; font-size: 14px; color: #bfb2a7;">
                                該当するお問い合わせデータが見つかりませんでした。
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @foreach($contacts as $contact)
                <div id="modal-{{ $contact->id }}" class="modal-backdrop">
                    <div
                        style="background-color: #ffffff; width: 550px; padding: 40px 50px; box-sizing: border-box; position: relative; box-shadow: 0 4px 25px rgba(0,0,0,0.15); color: #8b7f73; border-radius: 2px;">

                        <a href="{{ request()->fullUrlWithQuery([]) }}"
                            style="position: absolute; right: 25px; top: 20px; font-size: 22px; color: #bfb2a7; text-decoration: none; font-family: sans-serif;">×</a>

                        <table
                            style="width: 100%; border-collapse: separate; border-spacing: 0 20px; font-size: 14px; margin-top: 10px;">
                            <tr>
                                <td style="font-weight: bold; width: 35%; vertical-align: top;">お名前</td>
                                <td>{{ $contact->last_name }}&nbsp;&nbsp;{{ $contact->first_name }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold; vertical-align: top;">性別</td>
                                <td>@if($contact->gender == 1) 男性 @elseif($contact->gender == 2) 女性 @else その他 @endif</td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold; vertical-align: top;">メールアドレス</td>
                                <td>{{ $contact->email }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold; vertical-align: top;">電話番号</td>
                                <td>
                                    @if(strlen($contact->tel) === 11)
                                        {{ substr($contact->tel, 0, 3) }}-{{ substr($contact->tel, 3, 4) }}-{{ substr($contact->tel, 7) }}
                                    @elseif(strlen($contact->tel) === 10)
                                        @if(substr($contact->tel, 0, 2) === '03' || substr($contact->tel, 0, 2) === '06')
                                            {{ substr($contact->tel, 0, 2) }}-{{ substr($contact->tel, 2, 4) }}-{{ substr($contact->tel, 6) }}
                                        @else
                                            {{ substr($contact->tel, 0, 3) }}-{{ substr($contact->tel, 3, 3) }}-{{ substr($contact->tel, 6) }}
                                        @endif
                                    @else
                                        {{ $contact->tel }}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold; vertical-align: top;">住所</td>
                                <td>{{ $contact->address }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold; vertical-align: top;">建物名</td>
                                <td>{{ $contact->building ?? '' }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold; vertical-align: top;">お問い合わせの種類</td>
                                <td>{{ $contact->category->content ?? '' }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold; vertical-align: top;">お問い合わせ内容</td>
                                <td>
                                    <div style="white-space: pre-wrap; line-height: 1.6;">{{ $contact->detail }}</div>
                                </td>
                            </tr>
                        </table>

                        <div style="text-align: center; margin-top: 30px;">
                            <form action="{{ route('admin.destroy', $contact->id) }}" method="POST" style="margin: 0;"
                                onsubmit="return confirm('本当に削除しますか？');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    style="background-color: #ae321b; color: #ffffff; border: none; padding: 10px 40px; font-size: 13px; cursor: pointer; letter-spacing: 1px;">
                                    削除
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
@endsection