<?php
declare(strict_types=1);

namespace Hashtopolis\Sniffs\ControlStructures;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;

/**
 * Requires the two-keyword else if construct instead of elseif, per the
 * house style inherited from the IDEA scheme (SPECIAL_ELSE_IF_TREATMENT).
 *
 * The two are semantically equivalent in curly-brace syntax. The
 * alternative syntax (elseif (...): ... endif;) must keep the single
 * keyword — else if would require a nested if/endif pair — and is skipped.
 */
class RequiresElseIfSniff implements Sniff {

  /**
   * @return array<int|string>
   */
  public function register() {
    return [T_ELSEIF];
  }

  /**
   * @param \PHP_CodeSniffer\Files\File $phpcsFile The file being scanned.
   * @param int                        $stackPtr  The position of the current token in the stack.
   *
   * @return void
   */
  public function process(File $phpcsFile, $stackPtr) {
    $tokens = $phpcsFile->getTokens();

    // Alternative syntax: elseif (...): ... endif; needs the single keyword.
    if (isset($tokens[$stackPtr]['scope_opener']) === true
      && $tokens[$tokens[$stackPtr]['scope_opener']]['code'] === T_COLON) {
      return;
    }

    $fix = $phpcsFile->addFixableError('Use "else if" instead of "elseif"', $stackPtr, 'NotAllowed');
    if ($fix !== true) {
      return;
    }

    $phpcsFile->fixer->replaceToken($stackPtr, 'else if');
  }

}
