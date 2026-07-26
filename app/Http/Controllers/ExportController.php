<?php

namespace App\Http\Controllers;

use App\Exports\ActivityExport;
use App\Models\Activity;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function excel(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $repoId = $request->input('repo_id');

        $filename = 'Laporan_Aktivitas_'.Carbon::parse($date)->format('d_M_Y').'.xlsx';

        return Excel::download(new ActivityExport($date, $repoId), $filename);
    }

    public function pdf(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());
        $repoId = $request->input('repo_id');

        $query = Activity::with(['repository', 'githubCommit'])
            ->whereDate('activity_date', $date)
            ->orderBy('repository_id');

        if (! empty($repoId)) {
            $query->where('repository_id', $repoId);
        }

        $activitiesByRepo = $query->get()->groupBy('repository_id');

        $html = view('exports.pdf', [
            'activitiesByRepo' => $activitiesByRepo,
            'date' => Carbon::parse($date),
        ])->render();

        $options = new Options;
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'Laporan_Aktivitas_'.Carbon::parse($date)->format('d_M_Y').'.pdf';

        return response($dompdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }
}
