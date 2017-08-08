<?php
/**
 * @author Dmitriy Ostashev <ostashev@shogo.ru>
 */
interface BCommandHandlerInterface
{
  public function handle(BCommand $command, $params = []);
}