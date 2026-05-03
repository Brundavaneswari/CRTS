param(
    [string]$InputFile = 'README.md',
    [string]$OutputFile = 'CRTS_Documentation.docx'
)

$ErrorActionPreference = 'Stop'

$workspace = Split-Path -Parent $MyInvocation.MyCommand.Path
$readmePath = if ([System.IO.Path]::IsPathRooted($InputFile)) { $InputFile } else { Join-Path $workspace $InputFile }
$outputPath = if ([System.IO.Path]::IsPathRooted($OutputFile)) { $OutputFile } else { Join-Path $workspace $OutputFile }
$tempRoot = Join-Path $workspace '.docx-build'

if (Test-Path $tempRoot) {
    Remove-Item -LiteralPath $tempRoot -Recurse -Force
}

New-Item -ItemType Directory -Path $tempRoot | Out-Null
New-Item -ItemType Directory -Path (Join-Path $tempRoot '_rels') | Out-Null
New-Item -ItemType Directory -Path (Join-Path $tempRoot 'word') | Out-Null
New-Item -ItemType Directory -Path (Join-Path $tempRoot 'word\_rels') | Out-Null

function Escape-XmlText {
    param([string]$Text)

    if ($null -eq $Text) { return '' }

    $escaped = $Text.Replace('&', '&amp;')
    $escaped = $escaped.Replace('<', '&lt;')
    $escaped = $escaped.Replace('>', '&gt;')
    $escaped = $escaped.Replace('"', '&quot;')
    $escaped = $escaped.Replace("'", '&apos;')
    return $escaped
}

function New-ParagraphXml {
    param(
        [string]$Text,
        [string]$Style = '',
        [switch]$Bold,
        [switch]$Code
    )

    $safeText = Escape-XmlText $Text
    $styleXml = ''
    if ($Style -ne '') {
        $styleXml = "<w:pPr><w:pStyle w:val=""$Style""/></w:pPr>"
    }

    $runProps = ''
    if ($Bold -or $Code) {
        $parts = @()
        if ($Bold) { $parts += '<w:b/>' }
        if ($Code) { $parts += '<w:rFonts w:ascii="Consolas" w:hAnsi="Consolas"/>' }
        $runProps = "<w:rPr>$($parts -join '')</w:rPr>"
    }

    return "<w:p>$styleXml<w:r>$runProps<w:t xml:space=""preserve"">$safeText</w:t></w:r></w:p>"
}

$lines = Get-Content -LiteralPath $readmePath
$paragraphs = New-Object System.Collections.Generic.List[string]
$inCodeBlock = $false

foreach ($line in $lines) {
    if ($line -match '^```') {
        $inCodeBlock = -not $inCodeBlock
        continue
    }

    if ($inCodeBlock) {
        $paragraphs.Add((New-ParagraphXml -Text $line -Code))
        continue
    }

    if ($line -match '^# (.+)$') {
        $paragraphs.Add((New-ParagraphXml -Text $Matches[1] -Style 'Title'))
        continue
    }

    if ($line -match '^## (.+)$') {
        $paragraphs.Add((New-ParagraphXml -Text $Matches[1] -Style 'Heading1'))
        continue
    }

    if ($line -match '^### (.+)$') {
        $paragraphs.Add((New-ParagraphXml -Text $Matches[1] -Style 'Heading2'))
        continue
    }

    if ($line -match '^- (.+)$') {
        $paragraphs.Add((New-ParagraphXml -Text ("• " + $Matches[1])))
        continue
    }

    if ($line -match '^\|.+\|$') {
        $tableText = ($line -replace '^\|', '' -replace '\|$', '' -replace '\|', ' | ').Trim()
        $paragraphs.Add((New-ParagraphXml -Text $tableText -Code))
        continue
    }

    if ($line.Trim() -eq '') {
        $paragraphs.Add('<w:p/>')
        continue
    }

    $paragraphs.Add((New-ParagraphXml -Text $line))
}

$documentXml = @"
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:wpc="http://schemas.microsoft.com/office/word/2010/wordprocessingCanvas"
 xmlns:mc="http://schemas.openxmlformats.org/markup-compatibility/2006"
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"
 xmlns:m="http://schemas.openxmlformats.org/officeDocument/2006/math"
 xmlns:v="urn:schemas-microsoft-com:vml"
 xmlns:wp14="http://schemas.microsoft.com/office/word/2010/wordprocessingDrawing"
 xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing"
 xmlns:w10="urn:schemas-microsoft-com:office:word"
 xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"
 xmlns:w14="http://schemas.microsoft.com/office/word/2010/wordml"
 xmlns:wpg="http://schemas.microsoft.com/office/word/2010/wordprocessingGroup"
 xmlns:wpi="http://schemas.microsoft.com/office/word/2010/wordprocessingInk"
 xmlns:wne="http://schemas.microsoft.com/office/word/2006/wordml"
 xmlns:wps="http://schemas.microsoft.com/office/word/2010/wordprocessingShape"
 mc:Ignorable="w14 wp14">
  <w:body>
    $($paragraphs -join "`r`n    ")
    <w:sectPr>
      <w:pgSz w:w="12240" w:h="15840"/>
      <w:pgMar w:top="1440" w:right="1440" w:bottom="1440" w:left="1440" w:header="708" w:footer="708" w:gutter="0"/>
    </w:sectPr>
  </w:body>
</w:document>
"@

$stylesXml = @"
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:style w:type="paragraph" w:default="1" w:styleId="Normal">
    <w:name w:val="Normal"/>
    <w:qFormat/>
    <w:rPr>
      <w:rFonts w:ascii="Calibri" w:hAnsi="Calibri"/>
      <w:sz w:val="22"/>
    </w:rPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="Title">
    <w:name w:val="Title"/>
    <w:basedOn w:val="Normal"/>
    <w:qFormat/>
    <w:rPr>
      <w:b/>
      <w:sz w:val="34"/>
    </w:rPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="Heading1">
    <w:name w:val="heading 1"/>
    <w:basedOn w:val="Normal"/>
    <w:qFormat/>
    <w:rPr>
      <w:b/>
      <w:sz w:val="28"/>
    </w:rPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="Heading2">
    <w:name w:val="heading 2"/>
    <w:basedOn w:val="Normal"/>
    <w:qFormat/>
    <w:rPr>
      <w:b/>
      <w:sz w:val="24"/>
    </w:rPr>
  </w:style>
</w:styles>
"@

$contentTypesXml = @"
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
  <Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>
</Types>
"@

$packageRelsXml = @"
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>
"@

$documentRelsXml = @"
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>
"@

Set-Content -LiteralPath (Join-Path $tempRoot '[Content_Types].xml') -Value $contentTypesXml -Encoding UTF8
Set-Content -LiteralPath (Join-Path $tempRoot '_rels\.rels') -Value $packageRelsXml -Encoding UTF8
Set-Content -LiteralPath (Join-Path $tempRoot 'word\document.xml') -Value $documentXml -Encoding UTF8
Set-Content -LiteralPath (Join-Path $tempRoot 'word\styles.xml') -Value $stylesXml -Encoding UTF8
Set-Content -LiteralPath (Join-Path $tempRoot 'word\_rels\document.xml.rels') -Value $documentRelsXml -Encoding UTF8

if (Test-Path $outputPath) {
    Remove-Item -LiteralPath $outputPath -Force
}

Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$zip = [System.IO.Compression.ZipFile]::Open($outputPath, [System.IO.Compression.ZipArchiveMode]::Create)
try {
    $files = Get-ChildItem -LiteralPath $tempRoot -Recurse -File
    foreach ($file in $files) {
        $relativePath = $file.FullName.Substring($tempRoot.Length + 1).Replace('\', '/')
        $entry = $zip.CreateEntry($relativePath, [System.IO.Compression.CompressionLevel]::Optimal)
        $entryStream = $entry.Open()
        try {
            $fileStream = [System.IO.File]::OpenRead($file.FullName)
            try {
                $fileStream.CopyTo($entryStream)
            } finally {
                $fileStream.Dispose()
            }
        } finally {
            $entryStream.Dispose()
        }
    }
} finally {
    $zip.Dispose()
}

Remove-Item -LiteralPath $tempRoot -Recurse -Force

Write-Output "Created $outputPath"
