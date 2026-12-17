<?php

class payment_gateway extends rcube_plugin
{
    public $task = '?(?!login|logout).*';

    public function init()
    {
        $this->register_task('payment_gateway');

        $this->register_action('index', [$this, 'action']);

        $this->register_handler('body', [$this, 'render_page']);
    }

    public function action()
    {
        $rcmail = rcmail::get_instance();

        $rcmail->output->set_pagetitle('Payment Gateway');

        $rcmail->output->send('payment_gateway.payment');
    }

    public function render_page($attrib)
    {
        return '
        <div style="padding:30px;">
            <h2>Payment Gateway Demo</h2>
            <p>Welcome to the Roundcube Payment Portal.</p>
            <p>Demo payment interface is ready.</p>
        </div>';
    }
}
