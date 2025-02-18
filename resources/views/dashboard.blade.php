@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <section class="main-content w-100 px-4 px-xxl-5">
        <!-- <h1 class="heading mb-0 fw-bold">Dashboard</h1> -->
        <div class="dashboard-main donation-content d-flex">
            <div class="left-bar w-25 px-2 pt-3 pt-xxl-5">
                <div class="baddylogo">
                    <img src="{{ asset('assets/images/baldyview.png') }}" alt="" class="w-100">
                </div>
                <div class="text-center mt-3">
                    <p class="p-text fw-bold">Baldy View</p>
                    <p class="p-text fw-bold">Elementary School</p>
                    <p class="p-text fw-bold mt-4 text-capitalize" style="color: #e23b37;">PTA FUNDRAISER</p>
                    <p class="small-text">kindnessgames.com/baldyview</p>
                    <button class="dash-btns social mt-4">SHARE ON SOCIAL</button>
                    <button class="dash-btns resource mt-4">RESOURCES</button>
                </div>
            </div>
            <div class="right-bar w-75 px-md-3 px-xl-5 pt-4 pt-xxl-5">
                <div class="mid-content">
                    <div class="d-flex justify-content-between align-items-md-start align-items-center flex-md-row flex-column">
                        <div class="box">
                            <p class="p-text fw-bold">Missions Completed</p>
                            <div class="count mt-3 text-center">587</div>
                        </div>
                        <div class="box mt-md-0 mt-3">
                            <button class="dash-btns social">VIEW LEADERBOARD</button>
                            <p class="p-text days text-center mt-3">9 Days to Go</p>
                            <p class="p-text mt-3 text-center fw-light" style="color: #777575;">1/20/25 - 2/4/25</p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <p class="p-text fw-bold text-cntr">Money Raised</p>
                        <div class="progress-box d-flex align-items-center mt-3 flex-md-row flex-column">
                            <div class="pro-box">
                                <div class="progress me-md-4">
                                    <div class="progress-bar" role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                            <div class="value mt-md-0 mt-3">
                                <span class="increase">$12,300</span> of $100,000 
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="p-text fw-bold text-cntr">Participants</p>
                        <div class="progress-box d-flex align-items-center mt-3 flex-md-row flex-column">
                            <div class="pro-box">
                                <div class="progress me-md-4">
                                    <div class="progress-bar" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                            <div class="value mt-md-0 mt-3">
                                <span class="increase">97</span> of 105 to Become <span class="yellow-text">Verified Kind</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 d-flex align-items-md-start align-items-center flex-md-row flex-column">
                        <div class="box text-cntr">
                            <p class="p-text fw-bold">Top Student</p>
                            <p class="ptext mt-2 fw-bold redtext"><span style="color: #e23b37;">Jimmy Smith</span> - <span style="color: #a4a1a1;">$1220</span></p>
                        </div>
                        <div class="box ms-md-5 text-cntr">
                            <p class="p-text fw-bold">Top Classroom</p>
                            <p class="ptext mt-2 fw-bold redtext"><span style="color: #e23b37;">L. Fields</span> - <span style="color: #a4a1a1;">$6120</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection