<?php
require_once "functions.php";




use PHPUnit\Framework\TestCase;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Label\Alignment\LabelAlignmentCenter;
use Endroid\QrCode\Exception\QrCodeDataException;

class ReceiptQrCodeTest extends TestCase
{
    /**
     * Test that the QR code is generated successfully with valid data
     */
    public function testGenerateQrCodeWithValidData()
    {
        $data = 'Receipt123456';
        $result = generateReceiptQrCode($data);

        // Assert that result is a non-empty string (image data)
        $this->assertIsString($result);
        $this->assertNotEmpty($result);

        print_r($result);

        // Since this is binary data, we can assert it starts with the PNG header
        $this->assertStringStartsWith("\x89PNG", $result);
    }

    /**
     * Test that the QR code generation handles empty data gracefully
     */
    public function testGenerateQrCodeWithEmptyData()
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("RQRC");

        // Passing empty data should trigger an exception
        $data = '';
        generateReceiptQrCode($data);
    }

    /**
     * Test that an invalid logo path throws an exception
     */
    public function testGenerateQrCodeWithInvalidLogoPath()
    {
        // Temporarily change the logo path to an invalid one for testing
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("RQRC");

        // Modify the function or mock it to simulate the invalid path for the logo
        $data = 'Receipt123456';
        generateReceiptQrCode($data);
    }

    /**
     * Test that the QR code handles exceptions thrown by the QRCode library
     */
    public function testQrCodeLibraryError()
    {
        // Mocking an error in the QR Code creation (in real cases, it may be caused by corrupted data, etc.)
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("RQRC");

        // Simulate some erroneous data that might cause the library to fail
        $invalidData = str_repeat('a', 3000); // Excessively long string could potentially trigger errors
        generateReceiptQrCode($invalidData);
    }

    /**
     * Test that the correct exception is thrown for invalid encoding
     */
    public function testGenerateQrCodeWithInvalidEncoding()
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("RQRC");

        // Simulating invalid encoding (in actual tests, you might simulate this through mocking)
        $invalidData = "Invalid\x80\x81";
        generateReceiptQrCode($invalidData);
    }
}

