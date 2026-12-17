#!/bin/bash
set -e

NAME=$1
TARGET=$2

if [[ ! "$NAME" =~ ^[A-Za-z0-9_-]+$ ]]; then
          echo "invalid bundle name"
          exit 1
fi

VERSION=$(mysql bundles -N -e "select version from versions where bundle_name = '$NAME' and status = 'passed' order by version desc limit 1;")

if [ -z "$VERSION" ]; then
	echo "no previous version with that bundle name"
	exit 1
fi

if [ -z "$TARGET" ]; then
	echo "no target provided"
	exit 1
fi

./install.sh "$NAME" "$VERSION" "$TARGET"

echo "rolled back to bundle: $NAME v$VERSION on $TARGET" 
