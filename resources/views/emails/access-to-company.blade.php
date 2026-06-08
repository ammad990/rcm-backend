@component('mail::message', ['hideBorders' => true, 'centeredFooter' => true])
    <span class="preheader">
        {{$emailTemplate['subject']}} {{$company->name}} in {{env('APP_NAME')}}
    </span>
    <!--[if mso]>
    <center>
        <table cellpadding="0" cellspacing="0" border="0">
            <tr>
                <td width="570">
                <![endif]-->
                    <table width="100%" cellpadding="0" cellspacing="0" border="0" class="background-white"
                           style="margin: 0 auto; border-collapse: collapse; max-width: 570px;">
                        <tbody cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td class="background-gray text-center" style="padding-top: 33px; padding-bottom: 17px;">
                                    <img src="{{ URL::to('/') }}/img/ARProactiveLogo.png" alt="logo">
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <table width="100%"  cellpadding="0" cellspacing="0" border="0" role="presentation" class="border-before-logo">
                                        <body>
                                            <tr>
                                                <td style="padding: 40px 40px 10px 40px" width="100%">Hey {{ucfirst($user->first_name)}}!</td>
                                            </tr>
                                            <tr>
                                                <td class="padding-10-40" width="100%">You now have access to <b>Delta Healthcare</b> (id
                                                    {{$company->external_id}}) in AR Workflow Automation!</td>
                                            </tr>
                                            <tr>
                                                <td class="padding-10-40" width="100%">This is <b>in addition</b> to the other companies that you can already access.</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 10px 40px 40px 40px" width="100%">When you log in, <b>you will be able to select which company you want</b> to see.</td>
                                            </tr>
                                        </body>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td class="border-delimiter padding-10-40">
                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation" class="text-left">
                                        <body>
                                            <tr>
                                                <td colspan="2"  width="100%" class="font-bold text-gray padding-top-25 padding-bottom-25">Login</td>
                                            </tr>
                                            <tr>
                                                <td width="7%" class="padding-top-15">
                                                    <img width="24px" height="24px" src="{{ URL::to('/') }}/img/home.png" class="img-contain" style="margin-right: 15px" alt="Welcome">
                                                </td>
                                                <td width="93%" class="font-bold text-gray padding-top-15 padding-left-10">Website</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"  width="100%" class="font-size-16" style="padding-left: 44px">
                                                    <a class="link font-bold" href="{{env('POWERED_BY')}}">{{env('POWERED_BY')}}</a>
                                                    <span class="font-bold text-gray"> > Login > </span>
                                                    <span class="font-size-small">AR Workflows Automation</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="7%"  class="padding-top-25">
                                                    <img width="28px" height="30px" src="{{ URL::to('/') }}/img/user-bkg-black.png" class="img-contain" style="margin-right: 15px" alt="Welcome">
                                                </td>
                                                <td width="93%" class="font-bold text-gray padding-top-25 padding-left-10">Username</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" width="100%" style="padding-left: 44px">
                                                    <div class="margin-0 font-size-16 text-black font-bold">{{$user->email}}</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="7%" class="padding-top-25">
                                                    <img width="24px" height="24px" src="{{ URL::to('/') }}/img/key.png" class="img-contain" style="margin-right: 15px" alt="Welcome">
                                                </td>
                                                <td width="93%" class="font-bold text-gray padding-top-25 padding-left-10">Password</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" width="100%" class="font-size-small" style="padding-left: 44px">
                                                    Use your regular, existing password.
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"  width="100%">
                                                    @component('mail::button', [
                                                        'url' => env('APP_CLIENT_URL').'/auth/login',
                                                        'color' => 'green'
                                                        ])
                                                        Login in
                                                    @endcomponent
                                                </td>
                                            </tr>
                                        </body>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td class="padding-0-40">
                                    <p class="separator-line" style="font-size: 1px">&nbsp;</p>
                                </td>
                            </tr>
                            <tr>
                                <td class="padding-10-40">
                                    <table width="100%" cellpadding="0" cellspacing="0" role="presentation" class="text-left">
                                        <body>
                                            <tr>
                                                <td colspan="2" width="20%" class="font-bold text-gray padding-top-25 padding-bottom-25">Get training</td>
                                            </tr>
                                            <tr>
                                                <td width="7%">
                                                    <img width="24px" height="24px" src="{{ URL::to('/') }}/img/camera.png" class="img-contain" alt="Welcome">
                                                </td>
                                                <td width="93%">
                                                    <a class="link font-bold padding-left-10" href="https://docs.google.com/presentation/d/1mRQ9x_SqWT08BlL8C0FaEuRJSJ0l8j0aXy_zgRwbolA/edit#slide=id.g35ed75ccf_033">Training video watch here</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="7%">
                                                    <img width="24px" height="24px" src="{{ URL::to('/') }}/img/file-bkg-black.png" class="img-contain" alt="Welcome">
                                                </td>
                                                <td width="93%">
                                                    <a class="link font-bold padding-left-10" href="https://docs.google.com/presentation/d/1mRQ9x_SqWT08BlL8C0FaEuRJSJ0l8j0aXy_zgRwbolA/edit#slide=id.g35ed75ccf_033">Overview slides</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="7%">
                                                    <img width="24px" height="24px" src="{{ URL::to('/') }}/img/file-bkg-black.png" class="img-contain" alt="Welcome">
                                                </td>
                                                <td width="93%">
                                                    <a class="link font-bold padding-left-10" href="https://docs.google.com/presentation/d/1TBWnGhI2ZdqbAWHqO9Yifa6jUkvdf_Kbo2gLmBUzZms/edit#slide=id.g35ed75ccf_033">In Detail slides</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" width="100%" class="text-gray padding-bottom-25" style="padding-left: 44px">Tip: after you login, access the training by clicking the Support button.</td>
                                            </tr>
                                        </body>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td class="padding-0-40">
                                    <p class="separator-line" style="font-size: 1px">&nbsp;</p>
                                </td>
                            </tr>
                            <tr>
                                <td class="padding-10-40">
                                    <table border="0" width="100%" cellpadding="0" cellspacing="0" role="presentation" class="table-gray font-size-16 border-bottom-white-10">
                                        <body>
                                            <tr>
                                                <td width="100%" class="text-gray padding-top-25">
                                                    If you've got any questions, contact us at <a href = "mailto: workflows@arproactive.com">workflows@arproactive.com</a>.
                                                </td>
                                            </tr>
                                            <tr>
                                                <td width="100%" class="text-gray">
                                                    We are excited to get you started - and get your AR work flowing!
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-gray padding-top-45">
                                                    Thanks,<br>
                                                    The Team at {{config('app.name')}}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="font-size-small text-gray padding-top-10 padding-bottom-25">
                                                    (You're receiving this email because you, or somebody at your company, {{$company->name}}  signed you up for AR Workflows Automation from <a class="link font-size-small" href="{{env('POWERED_BY')}}">{{env('POWERED_BY')}}</a>)
                                                </td>
                                            </tr>
                                        </body>
                                    </table>
                                </td>
                            </tr>
                            <tr class="background-gray">
                                <td style="padding: 47px 0;">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                <!--[if mso]>
                </td>
            </tr>
        </table>
    </center>
    <![endif]-->
@endcomponent
