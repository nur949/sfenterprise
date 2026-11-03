@php
  $a = $application;
@endphp
<!doctype html>
<html>
<body style="margin:0;padding:24px;background:#f2f4f8;font-family:Arial,Helvetica,sans-serif;color:#111827">
  <table role="presentation" width="100%" style="max-width:620px;margin:0 auto;background:#ffffff;border:1px solid #e5e7eb;border-radius:8px">
    <tr><td style="padding:20px 24px;background:#081621;color:#ffffff;border-radius:8px 8px 0 0">
      <div style="font-size:13px;opacity:.7">{{ setting('site_name', 'SF Enterprise') }}</div>
      <div style="font-size:18px;font-weight:bold;margin-top:4px">New dealership application</div>
    </td></tr>
    <tr><td style="padding:20px 24px">
      <table role="presentation" width="100%" style="font-size:14px;line-height:1.5;border-collapse:collapse">
        @foreach(array_filter([
          'Business' => $a->business_name,
          'Address' => $a->business_address,
          'Owner' => $a->owner_name,
          'Mobile' => $a->phone,
          'Other brands' => $a->other_brands,
          'Experience' => $a->experience,
          'Nearby SF dealer' => $a->has_nearby_dealer ? ($a->nearby_dealer_location ?: 'Yes') : 'No',
        ]) as $label => $value)
          <tr>
            <td style="padding:6px 0;color:#6b7280;width:150px;vertical-align:top">{{ $label }}</td>
            <td style="padding:6px 0">{{ $value }}</td>
          </tr>
        @endforeach
      </table>
      <p style="font-size:13px;color:#6b7280;margin:16px 0 0">Bank details, nominees, photo, trade licence and NID are in Admin &gt; Dealers &gt; Applications. Received {{ $a->created_at->timezone('Asia/Dhaka')->format('d M Y, h:i A') }}.</p>
    </td></tr>
  </table>
</body>
</html>
