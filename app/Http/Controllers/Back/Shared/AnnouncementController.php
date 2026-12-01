<?php

namespace App\Http\Controllers\Back\Shared;

use App\Http\Controllers\Back\BackController;
use Illuminate\Http\Request;
use App\Http\Requests\Back\Shared\AnnouncementRequest;
use Session;
use App\Models\Announcement;
use App\Models\Recipient;

class AnnouncementController extends BackController
{
    /**
     * Set middleware for panel menu
     *
     * @return next request
     */
    // public function __construct()
    // {
    //     $this->middleware('panel.menu:pengaturan|pengumuman');
    // }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $time = Announcement::getYearMonth();

        return redirect( route('app.shared.pengumuman.archive', [$time[0], $time[1]]) );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('back.shared.announcement.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * AnnouncementRequest
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AnnouncementRequest $request)
    {
        $announcement = Announcement::add( $request->all() );

        return redirect( route('app.shared.pengumuman.show', $announcement) );
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Announcement  $announcement
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $announcement = Announcement::findOrfail($id);

        return view('back.shared.announcement.show', compact('announcement'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Announcement  $announcement
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $announcement   = Announcement::findOrfail($id);

        return view('back.shared.announcement.edit', compact('announcement'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Announcement  $announcement
     * @return \Illuminate\Http\Response
     */
    public function update(AnnouncementRequest $request, $id)
    {
        $announcement = Announcement::findOrfail($id);
        $announcement->edit( $request->all() );

        return redirect( route('app.shared.pengumuman.show', $announcement) )->with('success', 'Pengumuman sudah berhasil diupdate');
    }

    /**
     * Find new with year and month filtered
     *
     * @param  Request  $request with xhr request
     * @return corrector name
     */
    public function publish(Request $request)
    {
        if ($request->ajax())
        {
            return Announcement::publishNow($request->all());
        }
        else
        {
            abort(404);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Announcement  $announcement
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $announcement = Announcement::findOrfail($id);

        if( $announcement->delete() )
		{
			Session::flash('success', 'Pengumuman berhasil dihapus!');
		}
		else
		{
			Session::flash('warning', 'Pengumuman tidak berhasil dihapus!');
		}

        $time           = Announcement::getYearMonth();
        return redirect( route('app.shared.pengumuman.archive', [$time[0], $time[1]]) );
    }

    /**
     * Find new with year and month filtered
     *
     * @param  Request  $request
     * @return Announcement object
     */
    public function archive(Request $request)
    {
        $announcements      = Announcement::findArchive($request);
        $time               = $request['month']."/".$request['year'];

        return view('back.shared.announcement.index', compact('announcements', 'time'));
    }

    /**
     * Find new with year and month filtered
     *
     * @param  Request  $request
     * @return Announcement object
     */
    public function addLink($number)
    {
        if ( \Request::ajax() )
        {
            return view('back.shared.announcement.add_link', compact('number'));
        }
        else
        {
            abort(404);
        }
    }
}
