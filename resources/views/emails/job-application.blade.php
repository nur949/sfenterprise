@php
  $a = $application;
@endphp
<!doctype html>
<html>
<body style="margin:0;padding:24px;background:#f2f4f8;font-family:Arial,Helvetica,sans-serif;color:#111827">
  <table role="presentation" width="100%" style="max-width:620px;margin:0 auto;background:#ffffff;border:1px solid #e5e7eb;border-radius:8px">
    <tr><td style="padding:20px 24px;background:#081621;color:#ffffff;border-radius:8px 8px 0 0">
      <div style="font-size:13px;opacity:.7">{{ setting('site_name', 'SF Enterprise') }} careers</div>
      <div style="font-size:18px;font-weight:bold;margin-top:4px">{{ $a->type->label() }}: {{ $a->position }}</div>
    </td></tr>
    <tr><td style="padding:20px 24px">
      <table role="presentation" width="100%" style="font-size:14px;line-height:1.5;border-collapse:collapse">
        @foreach(array_filter([
          'Name' => $a->name,
          'Mobile' => $a->phone,
          'Email' => $a->email,
          'Date of birth' => $a->date_of_birth?->format('d M Y'),
          'Gender' => $a->gender ? \App\Models\JobApplication::GENDERS[$a->gender] ?? $a->gender : null,
          'Address' => $a->address,
          'Education' => trim($a->education.($a->institution ? ', '.$a->institution : '')) ?: null,
          'Experience' => $a->experience_years !== null ? $a->experience_years.' years' : null,
          'Current / last company' => $a->current_company,
          'Expected salary' => $a->expected_salary,
        ]) as $label => $value)
          <tr>
            <td style="padding:6px 0;color:#6b7280;width:170px;vertical-align:top">{{ $label }}</td>
            <td style="padding:6px 0">{{ $value }}</td>
          </tr>
        @endforeach
      </table>
      @if($a->message)
        <div style="margin-top:14px;padding:12px 14px;background:#f2f4f8;border-radius:6px;font-size:14px;line-height:1.6">{!! nl2br(e($a->message)) !!}</div>
      @endif
      <p style="font-size:13px;color:#6b7280;margin:16px 0 0">CV attached: {{ $a->cv_name }}. Received {{ $a->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}. Also saved in Admin &gt; Careers &gt; Applications.</p>
    </td></tr>
  </table>
</body>
</html>
