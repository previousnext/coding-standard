<?php

declare(strict_types=1);

namespace PreviousNext\CodingStandard\Tests\Sniffs;

use PHPUnit\Framework\Attributes\CoversClass;
use SlevomatCodingStandard\Sniffs\TypeHints\ClassConstantTypeHintSniff;

#[CoversClass(ClassConstantTypeHintSniff::class)]
final class ClassConstantTypeHintTest extends Base {

  public function testNoError(): void {
    $report = self::checkFile(__DIR__ . '/fixtures/ClassConstantTypeHintNoError.php');
    self::assertNoSniffErrorInFile($report);
  }

  public function testMissingNativeTypeHint(): void {
    $report = self::checkFile(__DIR__ . '/fixtures/ClassConstantTypeHintMissing.php');
    self::assertSame(2, $report->getErrorCount());
    self::assertSniffError($report, 12, ClassConstantTypeHintSniff::CODE_MISSING_NATIVE_TYPE_HINT);
    self::assertSniffError($report, 14, ClassConstantTypeHintSniff::CODE_MISSING_NATIVE_TYPE_HINT);
  }

  public function testUselessDocComment(): void {
    $report = self::checkFile(__DIR__ . '/fixtures/ClassConstantTypeHintUselessDocComment.php');
    self::assertSame(1, $report->getErrorCount());
    self::assertSniffError($report, 12, ClassConstantTypeHintSniff::CODE_USELESS_DOC_COMMENT);
  }

  public function testUselessVarAnnotation(): void {
    $report = self::checkFile(__DIR__ . '/fixtures/ClassConstantTypeHintUselessVarAnnotation.php');
    self::assertSame(1, $report->getErrorCount());
    self::assertSniffError($report, 15, ClassConstantTypeHintSniff::CODE_USELESS_VAR_ANNOTATION);
  }

  protected static function getSniffName(): string {
    return 'SlevomatCodingStandard.TypeHints.ClassConstantTypeHint';
  }

}
