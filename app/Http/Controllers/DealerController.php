<?php

namespace App\Http\Controllers;

use App\Models\Dealer;
use App\Support\BdLocations;
use Illuminate\Http\Request;

class DealerController extends Controller
{
    public function index(Request $request)
    {
        if (! dealers_enabled()) {
            return response()->view('front.dealers-off');
        }

        $districts = BdLocations::districts();
        $districtCounts = Dealer::where('is_active', true)->selectRaw('district, count(*) as total')
            ->groupBy('district')->pluck('total', 'district');

        // District and thana are matched against the known lists, so filter values never reach the query unchecked.
        $district = array_key_exists((string) $request->query('district'), $districts) ? $request->query('district') : null;
        $thanas = BdLocations::thanas($district);
        $thana = $district && array_key_exists((string) $request->query('thana'), $thanas) ? $request->query('thana') : null;
        $thanaCounts = $district
            ? Dealer::where('is_active', true)->where('district', $district)->whereNotNull('thana')
                ->selectRaw('thana, count(*) as total')->groupBy('thana')->pluck('total', 'thana')
            : collect();
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 60));

        $dealers = Dealer::listed()
            ->when($district, fn ($query) => $query->where('district', $district))
            ->when($thana, fn ($query) => $query->where('thana', $thana))
            ->when($q !== '', fn ($query) => $query->search($q))
            ->paginate(24)->withQueryString();

        // "Near me": the visitor's district from their location, or the closest district that has dealers.
        $local = collect();
        $myDistrict = $localDistrict = null;
        if (! $district && $q === '' && is_numeric($request->query('lat')) && is_numeric($request->query('lng'))) {
            $nearest = BdLocations::nearestDistricts((float) $request->query('lat'), (float) $request->query('lng'));
            $myDistrict = $nearest[0] ?? null;
            $localDistrict = collect($nearest)->first(fn ($d) => ($districtCounts[$d] ?? 0) > 0);
            if ($localDistrict) {
                $local = Dealer::listed()->where('district', $localDistrict)->take(6)->get();
            }
        }

        // No shop in the chosen thana: show the rest of that district instead of an empty page.
        $nearby = collect();
        $nearDistrict = null;
        if ($dealers->isEmpty() && $thana && ($districtCounts[$district] ?? 0) > 0) {
            $nearDistrict = $district;
            $nearby = Dealer::listed()->where('district', $district)->take(6)->get();
        }

        return view('front.dealers', compact(
            'dealers', 'districts', 'districtCounts', 'district', 'thanas', 'thanaCounts', 'thana', 'q',
            'local', 'myDistrict', 'localDistrict', 'nearby', 'nearDistrict'
        ));
    }
}
