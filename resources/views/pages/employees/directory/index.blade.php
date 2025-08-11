@extends('layouts.app')

@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
        <div class="text-end">
            <div class="actions">

            </div>
        </div>
    </div>
    <nav>
        <div class="nav nav-tabs" id="nav-tab" role="tablist">
            <a  href="{{ route('company.document.list') }}" class="nav-link " id="nav-leaves-tab"  type="button" role="tab" aria-controls="nav-leaves" aria-selected="true">Overview</a>
            <button class="nav-link active" id="nav-directory-tab" data-bs-toggle="tab" data-bs-target="#directory"  type="button" role="tab" aria-controls="nav-directory" aria-selected="true">Employee Directory & Org Chart</button>
        </div>
    </nav>
    <div class="tab-content" id="nav-tabContent">
        <div class="tab-pane fade show active" id="directory" role="tabpanel" aria-labelledby="nav-directory-tab">
            <div class="card-container mt-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fs-16 fw-semibold">Employee Directory</h3>
                    <div class="filters d-flex align-items-center gap-2 ">
                        <div class="search_by_name d-flex align-items-center gap-2">
                            <label for="search_by_name">Search:</label>
                            <input class="form-control" id="search_by_name" placeholder="Search for a name...">
                        </div>
                        <div class="filter_by d-flex align-items-center gap-2">
                            <label for="filter_by_department" style="min-width: 60px;">Filter by:</label>
                            <select class="form-select" id="filter_by_department" >

                            </select>
                            <select class="form-select" id="filter_by_region" >

                            </select>
                        </div>

                    </div>
                </div>
                <div class="row list row-cols-2 row-cols-md-3 g-4">
                    @foreach( $employees as $employee )
                        @php
                            $statusColors = ['AU' =>'success', 'AE' => 'warning', 'US' => 'primary', 'EU' => 'danger', 'CN' => 'info'];
                            $meta_fields = $employee->meta_fields;
                            $department = $employee->department;
                            $region = $employee->region;
                        @endphp
                        <div class="col-md-4 list-item" data-department="{{ $department->name }}" data-region="{{ $region->short_name }}">
                            <div class="card border-0">
                                <div class="card-body d-flex align-items-center p-4">
                                    @if( isset($meta_fields['profile_image']) )
                                        <div  class="avatar  avatar-xxl">
                                            <img src="{{ URL::signedRoute('secure.image.preview.direct', ['path' => encrypt($meta_fields['profile_image'])]) }}"
                                                 class="img-fluid rounded-circle" alt="{{ $employee->full_name }}">
                                        </div>
                                    @else
                                        <div
                                            class="d-flex align-items-center justify-content-center avatar avatar-xxl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                            <i class="fa fa-image text-gray-3 fs-16"></i>
                                        </div>
                                    @endif
                                    <div class="ms-2 d-flex flex-column g-2">
                                        <p class="text-dark mb-0">
                                            <span class="link-dark link-dark link-opacity-50-hover">{{ $employee->full_name }}</span>
                                        </p>
                                        <span class="fs-12 text-secondary">{{ $department->name ?? 'N/A' }}</span>
                                        <div class="mt-2 py-1 px-3 border rounded text-center border-{{ $statusColors[$region?->short_name ?? 0] }} text-{{ $statusColors[$region?->short_name ?? 0] }}" style="width: max-content">{{ $region?->short_name ?? 'N/A' }} Office</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <!-- Pagination -->
                <div id="dataTable_info" style="display: none"></div>
                <div id="pagination-wrapper" ></div>
            </div>

{{--            <div class="row">--}}
{{--                <div class="col-8">--}}
{{--                    <div class="card">--}}
{{--                        <div class="card-body">--}}
{{--                            <div id="orgchart"></div>--}}
{{--                            <div id="orgchart_div" style="width: 100%; height: 500px;"></div>--}}

{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="col-4">--}}
{{--                    <div class="card">--}}
{{--                        <div class="card-header">--}}
{{--                            <h3 class="fs-16 fw-semibold" >Company Charts</h3>--}}
{{--                        </div>--}}
{{--                        <div class="card-body p-0">--}}

{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

        </div>
    </div>
    <div id="chart"></div>
@endsection

@section('custom-scripts-tail')
{{--    <script src="https://balkan.app/js/OrgChart.js"></script>--}}
{{--    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>--}}

{{--    <!-- Load Treant.js Stylesheets -->--}}
{{--    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/treant-js@1.0.1/Treant.min.css">--}}
{{--    <link rel="stylesheet" href="https://fperucic.github.io/treant-js/examples/basic-example/basic-example.css">--}}


{{--    <style>--}}
{{--        #chart {--}}
{{--            margin: 0 auto;--}}
{{--            padding: 50px;--}}
{{--            width: 100%;--}}
{{--            max-width: 1200px;--}}
{{--            height: 600px;--}}
{{--        }--}}
{{--    </style>--}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                populateFilters();
                function populateFilters() {
                    const departments = new Set();
                    const regions = new Set();

                    $('.list-item').each(function () {
                        departments.add($(this).data('department'));
                        regions.add($(this).data('region'));
                    });

                    const $deptSelect = $('#filter_by_department');
                    const $regionSelect = $('#filter_by_region');

                    $deptSelect.append(`<option value="">All Departments</option>`);
                    departments.forEach(dept => {
                        $deptSelect.append(`<option value="${dept}">${dept}</option>`);
                    });

                    $regionSelect.append(`<option value="">All Regions</option>`);
                    regions.forEach(region => {
                        $regionSelect.append(`<option value="${region}">${region}</option>`);
                    });
                }

                // Keep paginator instance accessible here
                let paginator = null;

                function applyFilters() {
                    const searchVal = $('#search_by_name').val().toLowerCase();
                    const deptVal = $('#filter_by_department').val();
                    const regionVal = $('#filter_by_region').val();

                    $('.list-item').each(function () {
                        const name = $(this).find('span.link-dark').text().toLowerCase();
                        const dept = $(this).data('department');
                        const region = $(this).data('region');

                        const matchesSearch = name.includes(searchVal);
                        const matchesDept = deptVal === "" || dept === deptVal;
                        const matchesRegion = regionVal === "" || region === regionVal;

                        if (matchesSearch && matchesDept && matchesRegion) {
                            $(this).show();
                        } else {
                            $(this).hide();
                        }
                    });

                    // IMPORTANT: update paginator after filtering
                    if (paginator) {
                        paginator.updateItems();
                    }
                }



                // Initialize pagination
                if (document.getElementById('pagination-wrapper')) {
                    paginator = new Paginator({
                        containerSelector: '.row.list',
                        itemsPerPage: 9,
                        paginationWrapper: '#pagination-wrapper',
                        infoSelector: '#dataTable_info'
                    });
                }


                // ===== 3. Event Listeners =====
                $('#search_by_name').on('input', applyFilters);
                $('#filter_by_department').on('change', applyFilters);
                $('#filter_by_region').on('change', applyFilters);
            });
        });
        function loadScript(src) {
            return new Promise(function(resolve, reject) {
                const script = document.createElement('script');
                script.src = src;
                script.onload = resolve;
                script.onerror = reject;
                document.head.appendChild(script);
            });
        }

        window.addEventListener('load', async function () {
            const $ = window.jQuery;

            // try {
            //     await loadScript('https://code.jquery.com/ui/1.13.2/jquery-ui.min.js');
            //     await loadScript('https://cdn.jsdelivr.net/npm/treant-js@1.0.1/Treant.min.js');
            //     await loadScript('https://fperucic.github.io/treant-js/vendor/raphael.js');
            // } catch (err) {
            //     console.error('❌ Failed to load treant scripts', err);
            //     return;
            // }


                {{--new OrgChart(document.getElementById("orgchart"), {--}}
                {{--    nodeBinding: {--}}
                {{--        field_0: "name",--}}
                {{--        field_1: "title"--}}
                {{--    },--}}
                {{--    nodes: @json( $chartNodes )--}}
                {{--});--}}

                {{--google.charts.load('current', { packages: ['orgchart'] });--}}
                {{--google.charts.setOnLoadCallback(drawChart);--}}

                {{--function drawChart() {--}}
                {{--    var data = new google.visualization.DataTable();--}}
                {{--    data.addColumn('string', 'Name');--}}
                {{--    data.addColumn('string', 'Manager');--}}
                {{--    data.addColumn('string', 'ToolTip');--}}

                {{--    // Add rows for the org chart from Laravel--}}
                {{--    var rows = @json($orgChartData);--}}

                {{--    data.addRows(rows);--}}

                {{--    var chart = new google.visualization.OrgChart(document.getElementById('orgchart_div'));--}}
                {{--    chart.draw(data, {--}}
                {{--        allowHtml: true,--}}
                {{--        compactRows: true--}}
                {{--    });--}}
                {{--}--}}


                // Parse the PHP data into JavaScript
                {{--var orgData = @json($orgChartData);--}}



                {{--// Treant.js configuration--}}
                {{--var chartConfig = {--}}
                {{--    chart: {--}}
                {{--        container: "#chart",--}}

                {{--        connectors: {--}}
                {{--            type: 'step'--}}
                {{--        },--}}
                {{--        node: {--}}
                {{--            HTMLclass: 'nodeExample1'--}}
                {{--        },--}}

                {{--        animation: {--}}
                {{--            nodeAnimation: "bounce",--}}
                {{--            nodeSpeed: 700,--}}
                {{--            linkSpeed: 700--}}
                {{--        },--}}

                {{--        // Make the layout vertical (top to bottom)--}}
                {{--        levelSeparation: 40, // Space between levels--}}
                {{--        siblingSeparation: 30, // Space between sibling nodes--}}
                {{--        orientation: 'top', // Make the layout vertical (top to bottom)--}}
                {{--    },--}}
                {{--    nodeStructure: {--}}
                {{--        text: { name: "", title: "ENTTEC" },  // Empty root node (parent container)--}}
                {{--        children:--}}
                {{--            buildTree(orgData)--}}

                {{--    }--}}


                {{--};--}}

                {{--// Build the tree structure recursively--}}
                {{--function buildTree(data) {--}}
                {{--    return data.map(function (node) {--}}
                {{--        return {--}}
                {{--            text: { name: node.name, title: node.title },--}}
                {{--            children: node.children.length ? buildTree(node.children) : []--}}
                {{--        };--}}
                {{--    });--}}
                {{--}--}}



                {{--// Initialize the chart--}}
                {{--new Treant(chartConfig);--}}


        });
    </script>
@endsection

