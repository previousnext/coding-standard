<?php

declare(strict_types=1);

namespace Sniffs\fixtures;

/**
 * The class.
 */
final class ClassConstantTypeHintNoError {

  public const string ALPHA = 'alpha';

  public const int BRAVO = 1;

  /**
   * A constant with a description.
   *
   * @var list<string>
   */
  public const array CHARLIE = ['charlie'];

}
