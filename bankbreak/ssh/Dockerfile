FROM ubuntu:22.04
RUN apt-get update && apt-get install -y openssh-server && \
    mkdir /var/run/sshd && \
    useradd -m -s /bin/bash bankuser && \
    echo 'bankuser:banking123' | chpasswd && \
    mkdir -p /home/bankuser/secret && \
    echo 'FLAG{ssh_brut3_f0rc3_b4nkbr34k_st3p3}' > /home/bankuser/secret/flag.txt && \
    echo 'Bien joué ! Étape 4 : trouve le fichier SUID pour escalader en root.' >> /home/bankuser/secret/flag.txt && \
    chmod 600 /home/bankuser/secret/flag.txt && \
    sed -i 's/#PermitRootLogin prohibit-password/PermitRootLogin no/' /etc/ssh/sshd_config && \
    sed -i 's/#PasswordAuthentication yes/PasswordAuthentication yes/' /etc/ssh/sshd_config
EXPOSE 22
CMD ["/usr/sbin/sshd", "-D"]
