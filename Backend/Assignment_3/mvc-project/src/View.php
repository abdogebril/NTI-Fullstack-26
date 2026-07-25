<?php

namespace Abdullah\Mvc;

class View
{
    /**
     * Renders a view file from the /View directory.
     * $data is extracted into local variables available inside the view.
     */
    public static function render(string $fileName, array $data = []): void
    {
        $viewFile = __DIR__ . '/../View/' . $fileName;

        if (file_exists($viewFile)) {
            extract($data);
            include $viewFile;
        } else {
            echo "View file not found: {$fileName}";
        }
    }

    public static function renderPartial(string $fileName, array $data = []): void
    {
        self::render('layout/' . $fileName, $data);
    }
}
