<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>បោះពុម្ពបញ្ជីចំណងដៃ</title>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background-color: #525659;
            font-family: 'Kantumruy Pro', sans-serif;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .toolbar {
            position: fixed; top: 0; left: 0; right: 0;
            background: #323639; padding: 10px;
            text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            z-index: 1000;
        }

        .btn-download {
            background-color: #d4af37; color: white; border: none;
            padding: 10px 20px; border-radius: 5px; cursor: pointer;
            font-family: 'Kantumruy Pro', sans-serif; font-weight: bold;
            font-size: 16px; display: inline-flex; align-items: center; gap: 10px;
        }
        .btn-download:hover { background-color: #c19b2e; }

        #print-area {
            background: white; width: 210mm; min-height: 297mm;
            padding: 15mm; box-sizing: border-box;
            box-shadow: 0 0 10px rgba(0,0,0,0.5); margin-top: 60px;
        }

        /* Styles សម្រាប់ Header ក្នុង PDF */
        .header { 
            text-align: center; 
            border-bottom: 2px solid #d4af37; 
            padding-bottom: 15px; 
            margin-bottom: 20px; 
        }
        .header h1 { margin: 0; font-size: 24px; color: #333; font-weight: bold; }
        
        .couple-name { 
            color: #d4af37; 
            font-size: 20px; 
            margin: 10px 0 5px 0; 
            font-weight: bold; 
        }
        
        .info-text {
            color: #666;
            font-size: 13px;
            margin-bottom: 3px;
        }

        table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f8f9fa; text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>

    <div class="toolbar">
        <button onclick="generatePDF()" class="btn-download" id="dlBtn">
            <i class="fa-solid fa-download"></i> ទាញយកឯកសារ PDF
        </button>
    </div>

    <div id="print-area">
        <div class="header">
            <h1>បញ្ជីចំណងដៃអាពាហ៍ពិពាហ៍</h1>
            
            <div class="couple-name">
                {{ $setting->groom_name ?? 'កូនកម្លោះ' }} ❤️ {{ $setting->bride_name ?? 'កូនក្រមុំ' }}
            </div>

            @if(!empty($setting->phone))
            <div class="info-text">
                <i class="fa-solid fa-phone me-1"></i> លេខទំនាក់ទំនង: {{ $setting->phone }}
            </div>
            @endif

            @if(!empty($setting->address))
            <div class="info-text">
                <i class="fa-solid fa-map-marker-alt me-1"></i> ទីតាំង: {{ $setting->address }}
            </div>
            @endif

            <div class="info-text" style="margin-top: 10px; font-style: italic;">
                កាលបរិច្ឆេទចេញ: {{ date('d/m/Y') }}
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 40px;">ល.រ</th>
                    <th>ឈ្មោះភ្ញៀវ</th>
                    <th>អាសយដ្ឋាន</th>
                    <th class="text-right">ប្រាក់រៀល</th>
                    <th class="text-right">ប្រាក់ដុល្លារ</th>
                    <th class="text-center">កាលបរិច្ឆេទ</th>
                </tr>
            </thead>
            <tbody>
                @foreach($guests as $index => $guest)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td style="font-weight: bold;">{{ $guest->name }}</td>
                    <td>{{ $guest->address ?? '-' }}</td>
                    <td class="text-right">{{ $guest->amount_riel > 0 ? number_format($guest->amount_riel).' ៛' : '-' }}</td>
                    <td class="text-right">{{ $guest->amount_usd > 0 ? '$'.number_format($guest->amount_usd, 2) : '-' }}</td>
                    <td class="text-center">{{ $guest->created_at->format('d/m/Y h:i A') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background-color: #f0f0f0; font-weight: bold;">
                    <td colspan="3" class="text-right">សរុបរួម:</td>
                    <td class="text-right">{{ number_format($guests->sum('amount_riel')) }} ៛</td>
                    <td class="text-right">${{ number_format($guests->sum('amount_usd'), 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
        
        <div style="margin-top: 30px; text-align: right; font-size: 10px; color: #aaa;">
            Exported by Wedding App
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function generatePDF() {
            const element = document.getElementById('print-area');
            const btn = document.getElementById('dlBtn');
            const oldText = btn.innerHTML;
            
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> កំពុងដំណើរការ...';
            btn.disabled = true;

            const opt = {
                margin: 0,
                filename: 'Wedding_List.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2, useCORS: true },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            html2pdf().set(opt).from(element).save().then(() => {
                btn.innerHTML = oldText;
                btn.disabled = false;
            });
        }
    </script>
</body>
</html>