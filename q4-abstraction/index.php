<?php

declare(strict_types=1);

// Name: Nicholas
// Student ID: 22489222
// Question 4: Abstraction - Report Exporters


interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}


trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}.";
    }
}


abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "\nRecords: {$count}\n"
            . $this->stamp(date('Y-m-d'));
    }

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            return $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);

        $output = $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}


class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map(
            fn($column) => '"' . str_replace('"', '""', (string)$column) . '"',
            $columns
        ));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            fn($value) => '"' . str_replace('"', '""', (string)$value) . '"',
            $row
        ));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}


class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . " |\n";

        $separator = '| ' . implode(
            ' | ',
            array_fill(0, count($columns), '---')
        ) . ' |';

        return "# {$this->title}\n\n" . $header . $separator;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(
            fn($value) => str_replace('|', '\|', (string)$value),
            $row
        )) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}


function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $folder = __DIR__ . '/output';

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $extension = $e->getFileExtension();

    $path = $folder . '/' . $basename . '.' . $extension;

    $content = $e->export($rows);

    if (file_put_contents($path, $content) === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $path;
}


echo "STUDENT REPORT EXPORTERS\n";
echo "========================\n\n";

$rows = [
    [
        'Student' => 'Nicholas',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],
    [
        'Student' => 'Ama',
        'Course' => 'DCIT 203',
        'Score' => 78
    ],
    [
        'Student' => 'Kofi',
        'Course' => 'STAT 112',
        'Score' => 92
    ]
];

$csv = new CsvExporter("Student Scores");

$markdown = new MarkdownExporter("Student Scores");

// Export CSV
echo "CSV REPORT\n";
echo "----------\n";

echo $csv->export($rows);

echo "\n\n";

// Export Markdown
echo "MARKDOWN REPORT\n";
echo "---------------\n";

echo $markdown->export($rows);

echo "\n\n";


try {
    $csvPath = saveReport(
        $csv,
        $rows,
        'student_scores'
    );

    $markdownPath = saveReport(
        $markdown,
        $rows,
        'student_scores'
    );

    echo "FILES SAVED SUCCESSFULLY\n";
    echo $csvPath . "\n";
    echo $markdownPath . "\n";

} catch (RuntimeException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test abstract class
echo "\nTESTING ABSTRACT CLASS\n";

try {
    $report = new ReportExporter("Test");
} catch (Error $e) {
    echo "Rejected: Cannot instantiate an abstract class.\n";
}