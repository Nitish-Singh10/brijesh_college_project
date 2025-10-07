<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>{{ $resume->fname }} {{ $resume->lname }} - Resume</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 40px;
            background: #f2f2f2;
            color: #333;
            line-height: 1.5;
            font-size: 14px;
        }

        .resume {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 40px;
            border: 1px solid #ddd;
        }

        /* Header */
        .header {
            text-align: center;
            border-bottom: 2px solid #0073e6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0;
            font-size: 32px;
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        .header p {
            margin: 5px 0;
            color: #555;
        }

        /* Section */
        .section {
            margin-bottom: 25px;
        }

        .section h2 {
            font-size: 16px;
            text-transform: uppercase;
            margin-bottom: 10px;
            background: #e6f0ff;
            border-left: 4px solid #0073e6;
            padding-left: 10px;
        }

        /* Education / Certificates */
        .item {
            margin-bottom: 12px;
        }

        .item-title {
            font-weight: bold;
        }

        .item-sub {
            font-style: italic;
            color: #777;
        }

        /* Skills inline */
        .skills-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .skills-list li {
            display: inline-block;
            background: #0073e6;
            color: #fff;
            padding: 4px 10px;
            margin: 5px;
            border-radius: 3px;
            font-size: 13px;
        }

        .table-gap {
            padding: 10px;
        }

        /* Two column layout - flexbox */
        .columns {
            display: flex;
            gap: 20px;
        }

        .left-col {
            flex: 1;
        }

        .right-col {
            flex: 1;
        }
    </style>
</head>

<body>
    <div class="resume">
        <!-- Header -->
        <div class="header">
            <h1>
                {{ strtoupper($resume->fname) }} {{ strtoupper($resume->lname) }}
            </h1>
            <p>
                {{ $resume->phoneno }} | {{ $resume->email }} | {{ $resume->address }}
            </p>
        </div>

        <div class="columns">
            <!-- Left -->
            <div class="left-col">
                <!-- About -->
                <div class="section">
                    <h2>About Me</h2>
                    <p>{!! nl2br(e($resume->about)) !!}</p>
                </div>

                <!-- Skills -->
                <div class="section">
                    <h2>Skills</h2>
                    <ul class="skills-list">
                        @foreach($resume->skills ?? [] as $skill)
                            <li>{{ $skill }}</li>
                        @endforeach
                    </ul>
                </div>

                <!-- Education -->
                <div class="section">
                    <h2>Education</h2>
                    <table>
                        <tr>
                            <td class="table-gap">
                                <div class="item-title">{{ $resume->school_name }}</div>
                                <div>{{ $resume->school_board }} | {{ $resume->school_year }}</div>
                                <div>{{ $resume->school_marks }}</div>
                            </td>
                            <td class="table-gap">
                                <div class="item-title">{{ $resume->college_name }}</div>
                                <div>{{ $resume->college_board }} </div>
                                <div>{{ $resume->college_stream  }} | {{ $resume->college_year }}</div>
                                <div>{{ $resume->college_marks }}</div>
                            </td>
                            <td class="table-gap">
                                <div class="item-title">{{ $resume->school_name }}</div>
                                <div>{{ $resume->school_board }}</div>
                                <div>{{ $resume->school_marks }}</div>
                            </td>
                        </tr>
                    </table>
                </div>

                <!-- Certification -->
                <div class="section">
                    <h2>Certifications</h2>
                    @foreach($resume->certificate_name ?? [] as $index => $cert)
                        <div class="item">
                            <div class="item-title">{{ $cert }}</div>
                            <div>{{ $resume->certificate_org[$index] ?? '' }}</div>
                            <div class="item-sub">
                                {{ $resume->certificate_year[$index] ?? '' }}
                            </div>
                            <div style="font-size: 12px; color: #0073e6">
                                {{ $resume->certificate_url[$index] ?? '' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Right -->
            <div class="right-col">
                <!-- Experience -->
                <div class="section">
                    <h2>Work Experience</h2>
                    @foreach($resume->company ?? [] as $index => $company)
                        <div class="item">
                            <div class="item-title">{{ $resume->role[$index] ?? '' }}</div>
                            <div>{{ $company }}</div>
                            <div class="item-sub">{{ $resume->duration[$index] ?? '' }}</div>
                            <p>{{ $resume->description[$index] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</body>

</html>