FROM ubuntu:22.04
RUN apt-get update && apt-get install -y openssh-server python3 python3-pip sudo curl wget && \
    mkdir /var/run/sshd && \
    useradd -m -s /bin/bash player && \
    echo 'player:hacklab123' | chpasswd && \
    echo 'player ALL=(ALL) NOPASSWD: /usr/bin/python3' >> /etc/sudoers && \
    echo 'FLAG{sudo_python3_privesc_linux3sc4pe}' > /root/flag.txt && \
    chmod 600 /root/flag.txt && \
    sed -i 's/#PasswordAuthentication yes/PasswordAuthentication yes/' /etc/ssh/sshd_config
EXPOSE 22
CMD ["/usr/sbin/sshd", "-D"]
