<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Project Status Report</title>
    <style>
        body { font-family: sans-serif; color: #333; }
        .header { border-bottom: 2px solid #555; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { float: left; width: 150px; }
        .title { float: right; text-align: right; }
        .clear { clear: both; }
        h1 { margin: 0; font-size: 24px; color: #333; }
        .meta { font-size: 12px; color: #666; margin-top: 5px; }
        
        .section { margin-bottom: 30px; }
        h2 { font-size: 16px; border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 15px; color: #6366f1; uppercase; }
        
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th { background: #f3f4f6; text-align: left; padding: 8px; border-bottom: 1px solid #ddd; }
        td { padding: 8px; border-bottom: 1px solid #eee; }
        
        .status-badge { padding: 4px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; color: white; display: inline-block; }
        .bg-green { background-color: #10b981; }
        .bg-yellow { background-color: #f59e0b; }
        .bg-red { background-color: #ef4444; }
        
        .summary-box { background: #f9fafb; border: 1px solid #e5e7eb; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .metric { display: inline-block; width: 30%; text-align: center; }
        .metric-val { font-size: 18px; font-weight: bold; display: block; }
        .metric-label { font-size: 11px; color: #666; uppercase; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">
            <h1>Project Status Report</h1>
            <div class="meta">Generated on: {{ now()->format('M d, Y H:i') }}</div>
            <div class="meta">Prepared by: {{ Auth::user()->name ?? 'System' }}</div>
        </div>
        <div class="clear"></div>
    </div>

    <div class="section">
        <h2>Executive Summary</h2>
        <div class="summary-box">
            <div class="metric">
                <span class="metric-val" style="color: #6366f1;">12</span>
                <span class="metric-label">Active Projects</span>
            </div>
            <div class="metric">
                <span class="metric-val" style="color: #10b981;">85%</span>
                <span class="metric-label">Avg. Progress</span>
            </div>
            <div class="metric">
                <span class="metric-val" style="color: #f59e0b;">3</span>
                <span class="metric-label">At Risk</span>
            </div>
        </div>
        <p style="font-size: 12px; line-height: 1.5;">
            The overall project portfolio is performing well with 75% of projects on track. 
            Three projects have been flagged for schedule risk due to vendor delays. 
            Budget utilization is currently at 64% against a target of 60% for this quarter.
        </p>
    </div>

    <div class="section">
        <h2>Project Performance Detail</h2>
        <table>
            <thead>
                <tr>
                    <th>Project Name</th>
                    <th>Manager</th>
                    <th>Due Date</th>
                    <th>Progress</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach([
                    ['Custom Audit System', 'Sarah Connor', '2024-02-15', '92%', 'green'],
                    ['Network Upgrade', 'John Wick', '2024-03-01', '45%', 'yellow'],
                    ['Data Center Migration', 'Michael Scott', '2024-04-10', '15%', 'red'],
                    ['Mobile App V2', 'Jane Smith', '2024-02-28', '78%', 'green'],
                    ['ERP Integration', 'David Wallace', '2024-05-20', '30%', 'green'],
                ] as $proj)
                <tr>
                    <td><strong>{{ $proj[0] }}</strong></td>
                    <td>{{ $proj[1] }}</td>
                    <td>{{ $proj[2] }}</td>
                    <td>{{ $proj[3] }}</td>
                    <td><span class="status-badge bg-{{ $proj[4] }}">{{ strtoupper($proj[4] == 'green' ? 'On Track' : ($proj[4] == 'yellow' ? 'Risk' : 'Delayed')) }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Risk Registry (High Priority)</h2>
        <table>
            <thead>
                <tr>
                    <th>Risk Description</th>
                    <th>Project</th>
                    <th>Impact</th>
                    <th>Mitigation Strategy</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Vendor Hardware Delivery Delay</td>
                    <td>Data Center Migration</td>
                    <td style="color: #ef4444; font-weight: bold;">Critical</td>
                    <td>Expedite shipping, source alternative local vendor.</td>
                </tr>
                 <tr>
                    <td>API Incompatibility</td>
                    <td>Network Upgrade</td>
                    <td style="color: #f59e0b; font-weight: bold;">High</td>
                    <td>Develop middleware adapter layer.</td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 50px; border-top: 1px solid #ddd; padding-top: 10px; font-size: 10px; text-align: center; color: #999;">
        CONFIDENTIAL - INTERNAL USE ONLY | {{ config('app.name') }}
    </div>
</body>
</html>
