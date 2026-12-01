@extends('emails.layout')

@section('title', 'Laporan Penemuan Cocok — ' . config('app.name', 'SEEKA'))
@section('preheader', 'Seseorang melaporkan penemuan yang cocok dengan barang hilang Anda di ' . config('app.name', 'SEEKA') . '.')

@section('notice')
    Email pemberitahuan ini dikirim ke <strong style="color: #202124;">{{ $lostItem->user->email }}</strong> karena ada pengguna yang mengajukan penemuan untuk laporan kehilangan Anda.
@endsection

@section('content')
    <p style="margin: 0; text-align: center;">
        <img src="{{ config('mail.logo_url') ?: asset('images/seeka-mark.png') }}" width="52" height="52" alt="{{ config('app.name', 'SEEKA') }}" style="display: inline-block; width: 52px; height: 52px; border: 0; outline: none; text-decoration: none;">
    </p>

    <h1 class="headline" style="margin: 18px 0 8px; font-family: 'Open Sans', 'Segoe UI', Helvetica, Arial, sans-serif; font-size: 24px; font-weight: 600; line-height: 1.35; text-align: center; color: #202124;">
        Barang Anda Mungkin Ditemukan
    </h1>

    <p style="margin: 0; text-align: center; font-family: 'Open Sans', 'Segoe UI', Helvetica, Arial, sans-serif; font-size: 13px; line-height: 1.5; color: #5F6368;">
        Laporan kehilangan: {{ $lostItem->title }}
    </p>

    <div style="height: 1px; margin: 24px 0; background-color: #E8EAED; font-size: 1px; line-height: 1px;">&nbsp;</div>

    <p style="margin: 0; font-family: 'Open Sans', 'Segoe UI', Helvetica, Arial, sans-serif; font-size: 14px; line-height: 1.7; color: #3C4043;">
        Halo, {{ $lostItem->user->name }}.
    </p>

    <p style="margin: 12px 0 0; font-family: 'Open Sans', 'Segoe UI', Helvetica, Arial, sans-serif; font-size: 14px; line-height: 1.7; color: #3C4043;">
        <strong style="color: #202124;">{{ $finder->name }}</strong> melaporkan bahwa ia menemukan barang yang cocok dengan laporan kehilangan Anda (<strong style="color: #202124;">{{ $lostItem->title }}</strong>).
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top: 20px;">
        <tr>
            <td class="notice-cell" style="padding: 12px 14px; background-color: #F8F9FA; border: 1px solid #DADCE0; border-radius: 8px; font-family: 'Open Sans', 'Segoe UI', Helvetica, Arial, sans-serif; font-size: 12px; line-height: 1.6; color: #5F6368;">
                <strong style="color: #202124;">Keterangan penemuan:</strong> {{ $findingDescription }}
            </td>
        </tr>
    </table>

    <p style="margin: 16px 0 0; font-family: 'Open Sans', 'Segoe UI', Helvetica, Arial, sans-serif; font-size: 14px; line-height: 1.7; color: #3C4043;">
        Silakan periksa barang temuan tersebut dan ajukan klaim kepemilikan agar petugas dapat memverifikasi kecocokan ciri barang Anda.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top: 24px;">
        <tr>
            <td align="center">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td bgcolor="#921300" style="border-radius: 5px;">
                            <a href="{{ route('klaim.create', $foundItem) }}" target="_blank" rel="noopener" class="button-link" style="display: inline-block; padding: 12px 24px; border-radius: 5px; background-color: #921300; color: #FFFFFF; font-family: 'Open Sans', 'Segoe UI', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 600; line-height: 1.4; text-align: center; text-decoration: none;">
                                Ajukan Klaim Barang
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
@endsection
