@extends('layouts.app')

@section('title', 'Donations')

@section('content')
    <section class="main-content w-100 px-4 px-xxl-5 pt-4 pt-xxl-5">
        <h1 class="heading mb-0 fw-bold">Money Raised</h1>
        <div class="d-flex align-items-center mt-3 donation-content justify-content-between">
            <div class="progress-box d-flex align-items-center flex-md-row flex-column">
                <div class="pro-box">
                    <div class="progress me-md-4">
                        <div class="progress-bar" role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                <div class="value mt-md-0 mt-3">
                    <span class="increase">$12,300</span> of $100,000 
                </div>
            </div>
            <button class="donation mt-lg-0 mt-4">ADD DONATION</button>
        </div>
        <h1 class="heading mb-0 mt-lg-5 mt-3 pt-3 fw-bold">Donations</h1>
        <div class="lead-table-wrap donations">
            <table class="leads-table w-100 table table-striped table-bordered mt-4">
                <thead class="table-dark">
                    <tr>
                        <th scope="col" style="background:#f5f5f5;color: #737373;">Donor Name</th>
                        <th scope="col" style="background:#f5f5f5;color: #737373;">Student</th>                    
                        <th scope="col" style="background:#f5f5f5;color: #737373;">Teacher</th>
                        <th scope="col" style="background:#f5f5f5;color: #737373;">Type</th>
                        <th scope="col" style="background:#f5f5f5;color: #737373;text-align:center;">Amount</th>
                        <th scope="col" style="background:#f5f5f5;color: #737373;text-align:center;">Recieved</th>
                    </tr>
                </thead> 
                <tbody>
                    <tr>
                        <td>Jason Kitamura</td>  
                        <td>Jimmy Smith</td>
                        <td>L. Fields</td>  
                        <td>Mission</td>
                        <td class="text-center">$20</td>
                        <td class="text-center">1-15-25</td>
                    </tr>
                    <tr>
                        <td>Scotty Carlisle</td>  
                        <td>Jimmy Smith</td>
                        <td>L. Fields</td>  
                        <td>Flat</td>
                        <td class="text-center">$100</td>
                        <td class="text-center">1-15-25</td>
                    </tr>             
                </tbody>
            </table>
        </div>
    </section>
@endsection
