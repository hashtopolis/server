<?php
declare(strict_types=1);

namespace Hashtopolis\Sniffs\WhiteSpace;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;

/**
 * Disallows two or more consecutive blank lines between code lines.
 *
 * PHPCS tokenizes every line of a whitespace run as its own token, so a
 * blank line is a whitespace token that starts at column 1 and contains
 * nothing but whitespace and the line ending. Comment blocks are
 * tokenized as comment tokens including the blank lines inside them,
 * so blank line runs in commented-out code are not affected.
 */
class NoMultipleBlankLinesSniff implements Sniff {

  /**
   * @return array<int|string>
   */
  public function register() {
    return [T_WHITESPACE];
  }

  /**
   * @param \PHP_CodeSniffer\Files\File $phpcsFile The file being scanned.
   * @param int                         $stackPtr  The position of the current token in the stack.
   *
   * @return void
   */
  public function process(File $phpcsFile, $stackPtr) {
    $tokens = $phpcsFile->getTokens();
    if ($this->isBlankLine($phpcsFile, $tokens[$stackPtr]) === false) {
      return;
    }

    // Only the first blank line of a run reports the violation.
    if ($this->isBlankLine($phpcsFile, ($tokens[$stackPtr - 1] ?? null)) === true) {
      return;
    }

    $count = 1;
    $last = $stackPtr;
    while ($this->isBlankLine($phpcsFile, ($tokens[$last + 1] ?? null)) === true) {
      $count++;
      $last++;
    }
    if ($count < 2) {
      return;
    }

    // Ignore blank line runs at the very start or end of the file.
    if ($phpcsFile->findPrevious(T_WHITESPACE, ($stackPtr - 1), null, true) === false
      || $phpcsFile->findNext(T_WHITESPACE, ($last + 1), null, true) === false) {
      return;
    }

    $error = 'Expected at most one blank line; found %s';
    $fix = $phpcsFile->addFixableError($error, $stackPtr, 'TooManyBlankLines', [$count]);
    if ($fix !== true) {
      return;
    }

    // Keep the first blank line of the run and remove the remaining ones.
    $phpcsFile->fixer->beginChangeset();
    for ($i = ($stackPtr + 1); $i <= $last; $i++) {
      $phpcsFile->fixer->replaceToken($i, '');
    }
    $phpcsFile->fixer->endChangeset();
  }

  /**
   * Returns whether the given token is a whole blank line, i.e. a
   * whitespace token at column 1 that carries nothing but whitespace
   * and the line ending.
   *
   * @param \PHP_CodeSniffer\Files\File $phpcsFile The file being scanned.
   * @param array<string, mixed>|null   $token     The token to check, if it exists.
   *
   * @return bool
   */
  private function isBlankLine(File $phpcsFile, $token) {
    if ($token === null || $token['code'] !== T_WHITESPACE) {
      return false;
    }
    return $token['column'] === 1 && trim($token['content'], " \t") === $phpcsFile->eolChar;
  }

}
