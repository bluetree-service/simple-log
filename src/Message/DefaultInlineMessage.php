<?php

declare(strict_types=1);

namespace SimpleLog\Message;

class DefaultInlineMessage extends DefaultMessage
{
    /**
     * Last step of building, so line breaks from context values are joined too.
     * Not \R: without the "u" flag it matches byte 0x85, which is a part of "ą".
     *
     * @param array $context
     * @return $this
     */
    protected function buildContext(array $context): MessageInterface
    {
        parent::buildContext($context);
        $this->message = \preg_replace('/[\r\n]+/', ' | ', \rtrim($this->message, "\r\n")) . PHP_EOL;

        return $this;
    }

    /**
     * @return $this
     */
    protected function wrapMessage(): MessageInterface
    {
        $date = $this->dateTime();
        $this->message = '[' . $date . '] ' . $this->message;

        return $this;
    }

    /**
     * @param string|int $key
     * @param mixed $value
     * @param string $indent
     * @return $this
     */
    protected function processMessage(string|int $key, $value, string $indent): MessageInterface
    {
        $row = ' | ';

        if (!\is_int($key)) {
            $row .= $key . ':';
        }

        if (\is_array($value)) {
            $this->message .= $row;
            $this->buildMessage($value, $indent);
        } else {
            $this->message .= $row . $value;
        }

        return $this;
    }
}
