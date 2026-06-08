<style>
    .training .training-col{
        width: 33.33%;
    }
    @media  only screen and (max-width: 500px) {
        .training .b-x{
            border-left: none!important;
            border-right: none!important;
            /*border-top: 1px solid rgba(143, 155, 179, 0.48);*/
            /*border-bottom: 1px solid rgba(143, 155, 179, 0.48);*/
            padding: 15px 0;
        }

        .training span.bar{
            position: absolute!important;
            width: 15%;
            height: 1px;
            left: 42%;
            background-color: rgba(143, 155, 179, 0.48);
        }

        .training .training-col{
            display: block;
            width: 100%!important;
        }

    }
</style>
<table class="training" align="center" width="100%" cellpadding="0" cellspacing="0" role="presentation">
<thead>
<tr>
<th colspan="3">
<h2 class="main-title">Get training <span>After you login, access the training by clicking the Support button.</span>
</h2>
</th>
</tr>
</thead>
<tbody>
<tr>
<td align="center" class="training-col">
    <img src="{{ asset('/email/icons/video.png')  }}" width="24px" alt="" style="display: block" class="pb-15px">
    <a href="https://us02web.zoom.us/rec/share/voISjQ4ImDfiBN3OFnxO9hQu3k3Y3osvbkgyb7ONYKXCvFtQIL9lvvkSjiby7ffx.B3YqPUSWUEMPvsvN" class="no-underline"><b>Training video watch here</b></a>
</td>
<td align="center" class="training-col b-x">
    <span class="bar" style="top: 6px"></span>
    <img src="{{ asset('email/icons/file-blank.png') }}" width="24px" alt="" style="display: block" class="pb-15px">
    <a href="https://docs.google.com/presentation/d/1mRQ9x_SqWT08BlL8C0FaEuRJSJ0l8j0aXy_zgRwbolA/edit#slide=id.g35ed75ccf_033" class="no-underline"><b>Overview slides</b></a>
    <span class="bar" style="bottom: 8px"></span>
</td>
<td align="center" class="training-col">
    <img src="{{ asset('email/icons/file-text.png') }}" width="24px" alt="" style="display: block" class="pb-15px">
    <a href="https://docs.google.com/presentation/d/1TBWnGhI2ZdqbAWHqO9Yifa6jUkvdf_Kbo2gLmBUzZms/edit#slide=id.g35ed75ccf_033" class="no-underline"><b>Details Slide</b></a>
</td>
<tr>

<tr>
<td colspan="3">
<br>
<p>
<b style="font-size: 15px">
We are excited to get you started - and get your AR work flowing! <br>
Thanks, <br>
The Team at AR Proactive</b>
</p>

<p class="font-monospaced"> 
(You're receiving this email because you, or somebody at your company, {{ $company->name ?? $user->company->name ?? 'Above and Beyond Therapy' }} signed
you up for AR Workflows Automation from <a style="color: unset" href="{{env('POWERED_BY')}}">{{env('POWERED_BY')}}</a>)
</p>
</td>
</tr>
</tbody>
</table>
