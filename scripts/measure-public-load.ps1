param(
    [string] $Url = 'http://127.0.0.1:8000/',
    [int] $Requests = 10,
    [int] $WarmupRequests = 2
)

$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.Net.Http

if ($Requests -lt 1) {
    throw 'Requests must be at least 1.'
}

$handler = [System.Net.Http.HttpClientHandler]::new()
$handler.UseProxy = $false
$client = [System.Net.Http.HttpClient]::new($handler)
$client.Timeout = [TimeSpan]::FromSeconds(60)
$measurements = [System.Collections.Generic.List[double]]::new()
$bodyBytes = 0
$statusCode = 0

try {
    for ($i = 0; $i -lt ($WarmupRequests + $Requests); $i++) {
        $stopwatch = [System.Diagnostics.Stopwatch]::StartNew()
        $response = $client.GetAsync($Url).GetAwaiter().GetResult()
        $body = $response.Content.ReadAsByteArrayAsync().GetAwaiter().GetResult()
        $stopwatch.Stop()

        $statusCode = [int] $response.StatusCode
        $bodyBytes = $body.Length

        if (-not $response.IsSuccessStatusCode) {
            throw "Request failed with HTTP $statusCode for $Url"
        }

        if ($i -ge $WarmupRequests) {
            $measurements.Add($stopwatch.Elapsed.TotalMilliseconds)
        }

        $response.Dispose()
    }
}
finally {
    $client.Dispose()
}

$sorted = @($measurements | Sort-Object)
$sum = ($measurements | Measure-Object -Sum).Sum
$middle = [int] [Math]::Floor($sorted.Count / 2)
$median = if ($sorted.Count % 2 -eq 0) {
    ($sorted[$middle - 1] + $sorted[$middle]) / 2
} else {
    $sorted[$middle]
}
$p95Index = [Math]::Min($sorted.Count - 1, [int] [Math]::Ceiling($sorted.Count * 0.95) - 1)

[pscustomobject] @{
    Url = $Url
    Requests = $Requests
    WarmupRequests = $WarmupRequests
    HttpStatus = $statusCode
    BodyBytes = $bodyBytes
    AverageMs = [Math]::Round($sum / $measurements.Count, 2)
    MedianMs = [Math]::Round($median, 2)
    P95Ms = [Math]::Round($sorted[$p95Index], 2)
    MinMs = [Math]::Round($sorted[0], 2)
    MaxMs = [Math]::Round($sorted[-1], 2)
} | Format-List
