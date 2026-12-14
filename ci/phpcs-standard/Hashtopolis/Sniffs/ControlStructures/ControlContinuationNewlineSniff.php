<?php
declare(strict_types=1);

namespace Hashtopolis\Sniffs\ControlStructures;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;
use PHP_CodeSniffer\Util\Tokens;

/**
 * Forces the continuation keywords else, elseif, catch and finally to
 * start on their own line after the closing brace of the preceding
 * block (IDEA scheme: ELSE/CATCH/FINALLY_ON_NEW_LINE = true).
 *
 * The keyword line must use the same indentation as the closing brace;
 * the fixer copies it from the brace line.
 */
class ControlContinuationNewlineSniff implements Sniff {

  /**
   * @return array<int|string>
   */
  public function register() {
    return [T_ELSE, T_ELSEIF, T_CATCH, T_FINALLY];
  }

  /**
   * @param \PHP_CodeSniffer\Files\File $phpcsFile The file being scanned.
   * @param int                        $stackPtr  The position of the current token in the stack.
   *
   * @return void
   */
  public function process(File $phpcsFile, $stackPtr) {
    $tokens = $phpcsFile->getTokens();

    // Alternative syntax (else: / elseif (...):) — no brace precedes the keyword.
    if (isset($tokens[$stackPtr]['scope_opener']) === true
      && $tokens[$tokens[$stackPtr]['scope_opener']]['code'] === T_COLON) {
      return;
    }

    $closer = $phpcsFile->findPrevious(Tokens::$emptyTokens, ($stackPtr - 1), null, true);
    if ($closer === false || $tokens[$closer]['code'] !== T_CLOSE_CURLY_BRACKET) {
      return;
    }

    if ($tokens[$closer]['line'] !== $tokens[$stackPtr]['line']) {
      return;
    }

    $error = 'Expected "%s" to start on a new line after the closing brace';
    $data = [$tokens[$stackPtr]['content']];

    if ($phpcsFile->findNext(Tokens::$commentTokens, ($closer + 1), $stackPtr) !== false) {
      // A comment sits between the brace and the keyword; moving the
      // keyword would change what the comment documents, so leave it
      // to a human.
      $phpcsFile->addError($error, $closer, 'NewlineRequiredWithComment', $data);
      return;
    }

    $fix = $phpcsFile->addFixableError($error, $closer, 'NewlineRequired', $data);
    if ($fix !== true) {
      return;
    }

    $indent = $this->closingBraceIndent($tokens, $closer);

    $phpcsFile->fixer->beginChangeset();
    for ($i = ($closer + 1); $i < $stackPtr; $i++) {
      $phpcsFile->fixer->replaceToken($i, '');
    }
    $phpcsFile->fixer->addContent($closer, $phpcsFile->eolChar . $indent);
    $phpcsFile->fixer->endChangeset();
  }

  /**
   * Returns the indentation of the line the closing brace sits on.
   *
   * @param array<int, array<string, mixed>> $tokens
   * @param int                               $closer The position of the closing brace token.
   *
   * @return string
   */
  private function closingBraceIndent(array $tokens, $closer) {
    $line = $tokens[$closer]['line'];

    $first = $closer;
    for ($i = ($closer - 1); $i >= 0; $i--) {
      if ($tokens[$i]['line'] !== $line) {
        break;
      }
      $first = $i;
    }

    $indent = '';
    for ($i = $first; $i < $closer; $i++) {
      if ($tokens[$i]['code'] !== T_WHITESPACE) {
        // The brace does not start its line; fall back to no indent and
        // let Generic.WhiteSpace.ScopeIndent correct the result.
        return '';
      }
      $indent .= $tokens[$i]['content'];
    }

    $lastNewline = strrpos($indent, "\n");
    if ($lastNewline !== false) {
      $indent = substr($indent, ($lastNewline + 1));
    }

    return $indent;
  }

}
