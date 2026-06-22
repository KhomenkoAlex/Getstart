role :app, %w{157.245.32.51}, user: 'master_hncwhhuwsz', primary: true
set :deploy_to, '/applications/dccghuddga/public_html'
#set :branch, proc { `git rev-parse --abbrev-ref develop`.chomp }
set :branch, 'staging'

#ask :branch, `git rev-parse --abbrev-ref HEAD`.chomp

  set :ssh_options, {
    keys: %w(~/.ssh/id_rsa),
    forward_agent: false,
    #auth_methods: %w(password)
  }
