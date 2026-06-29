@extends('layouts.app')

@section('content')
        <style>
            html,
            body,
            #app,
            main,
            .wrapper {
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

            <div
            style="position: relative; width: 100%; min-height: 100vh; display: flex; justify-content: center; align-items: center; overflow: hidden; background-color: #ffffff;">

            <div
                style="position: absolute; font-family: 'Times New Roman', serif; font-size: 18vw; color: #f6f4f1; font-weight: normal; white-space: nowrap; user-select: none; z-index: 1; text-align: center; width: 100%; left: 50%; top: 50%; transform: translate(-50%, -50%); letter-spacing: -2px;">
                Thank you
            </div>

            <div style="position: relative; z-index: 2; text-align: center; padding: 0 20px;">

                <p style="color: #8b7f73; font-size: 20px; font-weight: bold; margin-bottom: 35px; letter-spacing: 1px;">
                    お問い合わせありがとうございました
                </p>

                <a href="/"
                    style="display: inline-block; background-color: #7b6f63; color: #ffffff; text-decoration: none; padding: 12px 60px; font-size: 14px; letter-spacing: 1px; transition: background-color 0.2s;">
                    HOME
                </a>
            </div>
        </div>
@endsection